<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Sylius\Component\Core\Model\AdminUserInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;


final class AdminChannelPoolContext implements AdminChannelPoolContextInterface
{
    public function __construct(
        private readonly TokenStorageInterface $tokenStorage,
        private readonly RequestStack        $requestStack,
        private readonly RepositoryInterface $channelPoolRepository,
        private readonly AdminContextInterface $adminContext
    )
    {
    }

    public function getChannelPool(): ?ChannelPoolInterface
    {

        if(!$this->adminContext->isAdmin()) {
            return null;
        }

        $request = $this->requestStack->getMainRequest();
        $user = $this->tokenStorage->getToken()->getUser();

        if (false === $user instanceof AdminUserInterface) {
            throw new \Exception("User is not an Admin user");
        }

        if (false === $user instanceof ChannelPoolsAwareInterface) {
            return null;
        }

        $session = $request->getSession();
        $channelPoolCode = $session->get('channel_pool');

        return $this->channelPoolRepository->findOneBy(['code' => $channelPoolCode]);
    }

    public function hasChannelPool(): bool
    {
        return null !== $this->getChannelPool();
    }

}
