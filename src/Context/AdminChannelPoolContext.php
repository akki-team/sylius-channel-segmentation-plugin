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
    private TokenStorageInterface $tokenStorage;
    private RequestStack        $requestStack;
    private RepositoryInterface $channelPoolRepository;

    public function __construct(
        TokenStorageInterface $tokenStorage,
        RequestStack        $requestStack,
        RepositoryInterface $channelPoolRepository
    )
    {
        $this->tokenStorage = $tokenStorage;
        $this->requestStack = $requestStack;
        $this->channelPoolRepository = $channelPoolRepository;
    }

    public function getChannelPool(): ?ChannelPoolInterface
    {
        $request = $this->requestStack->getMasterRequest();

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
