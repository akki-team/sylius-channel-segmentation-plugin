<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Provider;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Exception\ChannelPoolNotFoundException;
use Sylius\Bundle\CoreBundle\Provider\CustomerProviderInterface;
use Sylius\Component\Core\Exception\CustomerNotFoundException;
use Sylius\Component\Core\Model\CustomerInterface;
use Sylius\Component\Core\Repository\CustomerRepositoryInterface;

final class CustomerProvider implements CustomerProviderInterface
{
    public function __construct(
        private readonly ChannelPoolContextInterface $channelPoolContext,
        private readonly CustomerRepositoryInterface $customerRepository,

    )
    {
    }

    public function provide(string $email): CustomerInterface
    {
        $channelPool = $this->channelPoolContext->getChannelPool();

        if (null === $channelPool) {
            throw new ChannelPoolNotFoundException();
        }

        $customers = $this->customerRepository->findBy(['emailCanonical' => $email]);

        foreach ($customers as $customer) {
            if (true === $customer->hasChannelPool() && $channelPool === $customer->getChannelPool()) {
                return $customer;
            }
        }

        throw CustomerNotFoundException::withEmail($email);
    }

}
