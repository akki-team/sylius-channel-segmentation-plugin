<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Factory;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;
use Sylius\Component\Resource\Factory\FactoryInterface;

final class CustomerFactory implements FactoryInterface
{
    public function __construct(
        private readonly FactoryInterface            $decorated,
        private readonly ChannelPoolContextInterface $channelPoolContext
    )
    {
    }

    public function createNew()
    {
        $customer = $this->decorated->createNew();

        $channelPool = $this->channelPoolContext->getChannelPool();

        if (true === $channelPool instanceof ChannelPoolInterface && true === $customer instanceof ChannelPoolAwareInterface) {
            $customer->setChannelPool($channelPool);
        }

        return $customer;
    }

}
