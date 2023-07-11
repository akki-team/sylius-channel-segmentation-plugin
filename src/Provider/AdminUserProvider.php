<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Provider;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Sylius\Component\Core\Model\AdminUserInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Sylius\Component\User\Model\UserInterface;

final class AdminUserProvider implements UserProviderInterface
{
    private AdminChannelPoolContextInterface $adminChannelPoolContext;

    private RepositoryInterface $adminUserRepository;

    public function __construct(
        AdminChannelPoolContextInterface $adminChannelPoolContext,
        RepositoryInterface              $adminUserRepository
    )
    {
        $this->adminChannelPoolContext = $adminChannelPoolContext;
        $this->adminUserRepository = $adminUserRepository;
    }

    public function findOneByEmail(string $email): ?UserInterface
    {
        return $this->findOneByEmailChannelPool($this->adminChannelPoolContext->getChannelPool(), $email);
    }

    public function findOneByEmailChannelPool(ChannelPoolInterface $channelPool, string $email): ?UserInterface
    {
        /** @var ChannelPoolsAwareInterface|AdminUserInterface $adminUser */
        $adminUser = $this->adminUserRepository->findOneBy(['emailCanonical' => $email]);

        return $adminUser->hasChannelPool($channelPool) ? $adminUser : null;
    }


}