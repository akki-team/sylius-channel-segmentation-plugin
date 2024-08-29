<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Security;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Provider\ResourceChannelAwareProviderInterface;
use Sylius\Bundle\ResourceBundle\Controller\AuthorizationCheckerInterface;
use Sylius\Bundle\ResourceBundle\Controller\RequestConfiguration;
use Sylius\Bundle\ResourceBundle\Controller\SingleResourceProviderInterface;
use Sylius\Component\Channel\Model\ChannelAwareInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Core\Model\ChannelInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Sylius\Component\Resource\ResourceActions;
use Symfony\Component\DependencyInjection\ContainerInterface;

final class ChannelPoolAuthorizationChecker implements AuthorizationCheckerInterface
{
    public function __construct(
        private readonly ContainerInterface                    $container,
        private readonly AdminChannelContextInterface          $adminChannelContext,
        private readonly SingleResourceProviderInterface       $singleResourceProvider,
        private readonly ResourceChannelAwareProviderInterface $resourceChannelAwareProvider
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

        //Si on ne trouve pas la resource, alors on ne peut pas vérifier les permissions et on laisse Sylius se débrouiller.
        if (null === $resource) {
            return true;
        }

        //Si la resource est un channel, alors on regarde juste si on peut y accéder.
        if (true === $resource instanceof ChannelInterface && true === $this->adminChannelContext->hasChannel($resource)) {
            return true;
        }

        //A partir de la resource, on essaye de trouver à partir de l'entité si on a une entité liée qui est ChannelAware
        //La resource peut être ChannelAware.
        $resourceChannelAware = $this->resourceChannelAwareProvider->provide($resource);

        if (null === $resourceChannelAware) {
            return true;
        }

        foreach ($this->adminChannelContext->getChannels() as $channel) {
            if ($resourceChannelAware instanceof ChannelsAwareInterface && true === $resourceChannelAware->hasChannel($channel)) {
                return true;
            }

            if ($resourceChannelAware instanceof ChannelAwareInterface && $channel === $resourceChannelAware->getChannel()) {
                return true;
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
