<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Controller;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminUserContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ContextInterface;
use Sylius\Bundle\ResourceBundle\Controller\RequestConfiguration;
use Sylius\Bundle\ResourceBundle\Controller\ResourcesResolverInterface;
use Sylius\Component\Channel\Model\ChannelAwareInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;

final class AdminResourcesResolver implements ResourcesResolverInterface
{
    private ResourcesResolverInterface   $decorated;
    private ContextInterface             $context;
    private AdminChannelContextInterface $adminChannelContext;
    private AdminUserContextInterface    $adminUserContext;

    public function __construct(
        ResourcesResolverInterface   $decorated,
        ContextInterface             $context,
        AdminChannelContextInterface $adminChannelContext,
        AdminUserContextInterface    $adminUserContext
    )
    {
        $this->decorated = $decorated;
        $this->context = $context;
        $this->adminChannelContext = $adminChannelContext;
        $this->adminUserContext = $adminUserContext;
    }

    public function getResources(RequestConfiguration $requestConfiguration, RepositoryInterface $repository): array
    {
        $resources = $this->decorated->getResources($requestConfiguration, $repository);

        if (false === $this->context->isAdmin()) {
            return $resources;
        }

        $resources = array_filter($resources, function ($resource) {

            if (true === $this->adminUserContext->isSuperAdministrator()) {
                return true;
            }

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

        //On est obligé de recalculer les clés, parce que sinon ça fait planter la partie Taxonomie d'une fiche produit
        return array_values($resources);
    }

}
