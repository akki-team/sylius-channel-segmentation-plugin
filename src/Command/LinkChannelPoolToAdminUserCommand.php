<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Command;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Doctrine\ORM\EntityManagerInterface;
use Sylius\Component\Core\Model\AdminUserInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Style\SymfonyStyle;

final class LinkChannelPoolToAdminUserCommand extends Command
{
    protected static $defaultName = 'akki:pool:admin';

    private RepositoryInterface    $channelPoolRepository;
    private RepositoryInterface    $adminUserRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(
        RepositoryInterface    $channelPoolRepository,
        RepositoryInterface    $adminUserRepository,
        EntityManagerInterface $entityManager
    )
    {
        $this->channelPoolRepository = $channelPoolRepository;
        $this->adminUserRepository = $adminUserRepository;
        $this->entityManager = $entityManager;
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('Permet de lier un compte administrateur à des pools de channels');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $channelPools = $this->channelPoolRepository->findAll();

        if (true === empty($channelPools)) {
            $io->error('Aucun pool de channel n\'est présent. Vous pouvez en créer avec la commande "bin/console akki:pool:create"');
            return Command::FAILURE;
        }

        $adminUsers = $this->adminUserRepository->findAll();


        $question = new ChoiceQuestion('Quel administrateur utiliser ?', array_map(static fn(AdminUserInterface $adminUser) => $adminUser->getEmail(), $adminUsers));
        $answer = $io->askQuestion($question);

        /** @var ChannelPoolsAwareInterface $adminUser */
        $adminUser = $this->adminUserRepository->findOneBy(['email' => $answer]);

        $question = new ChoiceQuestion('Quels pool lier ?', array_map(static fn(ChannelPoolInterface $channelPool) => $channelPool->getCode(), $channelPools));
        $question->setMultiselect(true);

        $channelPoolCodes = $io->askQuestion($question);

        foreach ($channelPoolCodes as $channelPoolCode) {
            $channelPool = $this->channelPoolRepository->findOneBy(['code' => $channelPoolCode]);
            $adminUser->addChannelPool($channelPool);
        }

        $this->entityManager->flush();

        $io->success('Compte administrateur mis à jour !');

        return Command::SUCCESS;
    }
}
