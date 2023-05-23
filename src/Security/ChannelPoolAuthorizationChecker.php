<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Security;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\PoolableInterface;
use Sylius\Bundle\ResourceBundle\Controller\AuthorizationCheckerInterface;
use Sylius\Bundle\ResourceBundle\Controller\RequestConfiguration;
use Sylius\Bundle\ResourceBundle\Controller\SingleResourceProviderInterface;
use Sylius\Component\Channel\Model\ChannelAwareInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Core\Model\AdminUser;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Sylius\Component\Resource\ResourceActions;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\Security\Core\Security;

final class ChannelPoolAuthorizationChecker implements AuthorizationCheckerInterface
{
    public function __construct(
        private readonly ContainerInterface              $container,
        private readonly SingleResourceProviderInterface $singleResourceProvider,
        private readonly Security                        $security
    )
    {
    }

    public function isGranted(RequestConfiguration $configuration, string $permission): bool
    {
        if (true === in_array($this->getPermissionAction($permission), [ResourceActions::INDEX, ResourceActions::CREATE])) {
            return true;
        }

        /** @var RepositoryInterface $repository */
        $repository = $this->container->get($configuration->getMetadata()->getServiceId('repository'));
        $resource = $this->singleResourceProvider->get($configuration, $repository);

        //Si on a pas la notion de channel sur l'entité, alors on ignore la vérification avec le pool de channel
        if (false === $resource instanceof ChannelsAwareInterface && false === $resource instanceof ChannelAwareInterface) {
            return true;
        }

        /** @var AdminUser|PoolableInterface $user */
        $user = $this->security->getUser();

        foreach ($user->getChannelPools() as $channelPool) {
            foreach ($channelPool->getChannels() as $channel) {

                if ($resource instanceof ChannelsAwareInterface && true === $resource->hasChannel($channel)) {
                    return true;
                }

                if ($resource instanceof ChannelAwareInterface && $channel === $resource->getChannel()) {
                    return true;
                }
            }
        }

        return false;
    }

    private function getPermissionAction(string $permission): string
    {
        $data = explode('.', $permission);

        return end($data);
    }

}