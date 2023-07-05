<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Command;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Doctrine\ORM\EntityManagerInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Sylius\Component\Taxonomy\Model\TaxonInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Style\SymfonyStyle;

final class LinkChannelPoolToTaxonCommand extends Command
{
    protected static $defaultName = 'akki:pool:taxon';

    private RepositoryInterface    $channelPoolRepository;
    private RepositoryInterface    $taxonRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(
        RepositoryInterface    $channelPoolRepository,
        RepositoryInterface    $taxonRepository,
        EntityManagerInterface $entityManager
    )
    {
        $this->channelPoolRepository = $channelPoolRepository;
        $this->taxonRepository = $taxonRepository;
        $this->entityManager = $entityManager;
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('Permet d\'associer les taxons aux canaux d\'un pool de canaux.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $channelPools = $this->channelPoolRepository->findAll();
        $taxons = $this->taxonRepository->findAll();

        if (true === empty($channelPools)) {
            $io->error('Aucun pool de channel n\'est présent. Vous pouvez en créer avec la commande "bin/console akki:pool:create"');
            return Command::FAILURE;
        }


        $question = new ChoiceQuestion('Quels taxons souhaitez-vous lier ? (Les enfants des taxons sélectionnés seront aussi liés)', array_map(static fn(TaxonInterface $taxon) => $taxon->getCode(), $taxons));
        $question->setMultiselect(true);
        $taxonCodes = $io->askQuestion($question);

        $question = new ChoiceQuestion('Quel pool de canaux souhaitez-vous associer aux taxons ?', array_map(static fn(ChannelPoolInterface $channelPool) => $channelPool->getCode(), $channelPools));
        $channelPoolCode = $io->askQuestion($question);

        /** @var ChannelPoolInterface $channelPool */
        $channelPool = $this->channelPoolRepository->findOneBy(['code' => $channelPoolCode]);

        foreach ($taxonCodes as $taxonCode) {
            /** @var ChannelsAwareInterface $taxon */
            $taxon = $this->taxonRepository->findOneBy(['code' => $taxonCode]);
            $this->addChannelPoolToChildren($taxon, $channelPool);
            $this->entityManager->flush();
        }

        $io->success('Les taxons ont bien été associés.');

        return Command::SUCCESS;
    }

    public function addChannelPoolToChildren($taxon, ChannelPoolInterface $channelPool): void
    {
        foreach ($channelPool->getChannels() as $channel) {
            $taxon->addChannel($channel);
        }

        foreach ($taxon->getChildren() as $child) {
            $this->addChannelPoolToChildren($child, $channelPool);
        }
    }
}
