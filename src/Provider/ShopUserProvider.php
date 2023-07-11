<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Provider;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Sylius\Component\Core\Model\CustomerInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Sylius\Component\User\Model\UserInterface;

final class ShopUserProvider implements UserProviderInterface
{
    private ChannelPoolContextInterface $channelPoolContext;

    private RepositoryInterface $customerRepository;

    public function __construct(
        ChannelPoolContextInterface $channelPoolContext,
        RepositoryInterface         $customerRepository
    )
    {
        $this->channelPoolContext = $channelPoolContext;
        $this->customerRepository = $customerRepository;
    }

    public function findOneByEmail(string $email): ?UserInterface
    {
        return $this->findOneByEmailChannelPool($this->channelPoolContext->getChannelPool(), $email);
    }

    public function findOneByEmailChannelPool(ChannelPoolInterface $channelPool, string $email): ?UserInterface
    {
        $customer = $this->customerRepository->findOneBy(['emailCanonical' => $email, 'channelPool' => $channelPool]);

        return null !== $customer ? $customer->getUser() : null;
    }


}