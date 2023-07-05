<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Command;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;
use Doctrine\ORM\EntityManagerInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ChoiceQuestion;
use Symfony\Component\Console\Style\SymfonyStyle;

final class LinkChannelPoolToCustomerCommand extends Command
{
    protected static $defaultName = 'akki:pool:customer';
    private RepositoryInterface    $channelPoolRepository;
    private RepositoryInterface    $customerRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(
        RepositoryInterface    $channelPoolRepository,
        RepositoryInterface    $customerRepository,
        EntityManagerInterface $entityManager
    )
    {
        $this->channelPoolRepository = $channelPoolRepository;
        $this->customerRepository = $customerRepository;
        $this->entityManager = $entityManager;
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->setDescription('Permet d\'associer les comptes clients n\'ayant pas de pool de canaux à un pool de canaux.');
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $io = new SymfonyStyle($input, $output);

        $channelPools = $this->channelPoolRepository->findAll();

        if (true === empty($channelPools)) {
            $io->error('Aucun pool de channel n\'est présent. Vous pouvez en créer avec la commande "bin/console akki:pool:create"');
            return Command::FAILURE;
        }

        /** @var ChannelPoolAwareInterface[] $customers */
        $customers = $this->customerRepository->findBy(['channelPool' => null]);

        $question = new ChoiceQuestion('Quel pool de canaux souhaitez-vous associer aux clients n\'ayant pas de pool de canaux ?', array_map(static fn(ChannelPoolInterface $channelPool) => $channelPool->getCode(), $channelPools));
        $answer = $io->askQuestion($question);

        $channelPool = $this->channelPoolRepository->findOneBy(['code' => $answer]);

        foreach ($customers as $key => $customer) {
            $customer->setChannelPool($channelPool);

            if (0 === $key % 100) {
                $this->entityManager->flush();
            }
        }

        $this->entityManager->flush();

        $io->success('Les clients ont bien été associé.');

        return Command::SUCCESS;
    }
}
