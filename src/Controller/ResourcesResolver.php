<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Controller;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Sylius\Bundle\ResourceBundle\Controller\RequestConfiguration;
use Sylius\Bundle\ResourceBundle\Controller\ResourcesResolverInterface;
use Sylius\Component\Channel\Model\ChannelAwareInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;

final class ResourcesResolver implements ResourcesResolverInterface
{
    public function __construct(
        private readonly ResourcesResolverInterface   $decorated,
        private readonly AdminChannelContextInterface $adminChannelContext
    )
    {
    }

    public function getResources(RequestConfiguration $requestConfiguration, RepositoryInterface $repository): array
    {
        return array_filter($this->decorated->getResources($requestConfiguration, $repository), function ($resource) {
            if (false === $resource instanceof ChannelsAwareInterface && false === $resource instanceof ChannelAwareInterface) {
                return true;
            }

            if ($resource instanceof ChannelsAwareInterface) {
                foreach ($resource->getChannels() as $channel) {
                    if (true === $this->adminChannelContext->hasChannel($channel)) {
                        return true;
                    }
                }
            }

            if ($resource instanceof ChannelAwareInterface) {
                return true === $this->adminChannelContext->hasChannel($resource->getChannel());
            }

            return false;
        });
    }

}