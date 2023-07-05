<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Command;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPool;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Doctrine\ORM\EntityManagerInterface;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Resource\Factory\FactoryInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\Console\Question\Question;
use Symfony\Component\Console\Style\SymfonyStyle;

final class CreateChannelPoolCommand extends Command
{
    protected static $defaultName = 'akki:pool:create';

    private FactoryInterface       $channelPoolFactory;
    private RepositoryInterface    $channelPoolRepository;
    private RepositoryInterface    $channelRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(
        FactoryInterface       $channelPoolFactory,
        RepositoryInterface    $channelPoolRepository,
        RepositoryInterface    $channelRepository,
        EntityManagerInterface $entityManager
    )
    {
        $this->channelPoolFactory = $channelPoolFactory;
        $this->channelPoolRepository = $channelPoolRepository;
        $this->channelRepository = $channelRepository;
        $this->entityManager = $entityManager;
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('Permet de créer ou modifier des pools de channel et de les lier à des channels');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $channels = $this->getChannelsAvailable();

        if (true === empty($channels)) {
            $io->error('Il n\'y a pas de channel de disponibles à associer à un pool. Soit il n\'y a aucun channel, soit ils ont déjà tous un pool d\'associé');

            return Command::FAILURE;
        }

        $channelPool = $this->askForChannelPoolCode($io);

        $this->askForChannels($io, $channelPool);

        $isNewPool = false;

        if (false === $this->entityManager->contains($channelPool)) {
            $this->entityManager->persist($channelPool);
            $isNewPool = true;
        }

        $this->entityManager->flush();

        if (true === $isNewPool) {
            $io->success('Création réussie');
        } else {
            $io->success('Mise à jour réussie');
        }

        return Command::SUCCESS;
    }

    private function askForChannelPoolCode(SymfonyStyle $io): ChannelPoolInterface
    {
        $question = new Question('Veuillez saisir le code du pool à créer');
        $channelPoolCode = $io->askQuestion($question);

        /** @var ChannelPoolInterface $channelPool */
        $channelPool = $this->channelPoolRepository->findOneBy(['code' => $channelPoolCode]);

        if (null !== $channelPool) {
            $question = new ConfirmationQuestion('Le pool existe déjà. Souhaitez-vous l\'utiliser ?');

            if (true === $io->askQuestion($question)) {
                return $channelPool;
            }

            return $this->askForChannelPoolCode($io);
        }

        /** @var ChannelPoolInterface $channelPool */
        $channelPool = $this->channelPoolFactory->createNew();

        $question = new Question('Veuillez saisir le nom du pool');
        $channelPoolName = $io->askQuestion($question);

        $channelPool->setCode($channelPoolCode);
        $channelPool->setName($channelPoolName);

        return $channelPool;
    }

    private function askForChannels(SymfonyStyle $io, ChannelPool $channelPool): void
    {
        $channels = $this->getChannelsAvailable();
        $question = new ChoiceQuestion('Quels channels associer à ce pool ?', array_map(static fn(ChannelInterface $channel) => $channel->getCode(), $channels));
        $question->setMultiselect(true);

        $answer = $io->askQuestion($question);

        $channels = array_filter($channels, static fn(ChannelInterface $channel) => true === in_array($channel->getCode(), $answer));

        foreach ($channels as $channel) {
            $channelPool->addChannel($channel);
        }
    }

    /**
     * @return ChannelInterface[]
     */
    private function getChannelsAvailable(): array
    {
        return $this->channelRepository->findBy(['channelPool' => null]);
    }
}
