<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Controller\Action;

use Doctrine\ORM\EntityManagerInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Twig\Environment;


class SwitchChannelPoolContextAction
{
    public function __construct(
        private readonly TokenStorageInterface $tokenStorage,
        private readonly Environment           $twig,
        private readonly RepositoryInterface   $channelPoolRepository
    )
    {
    }

    public function displayAction(Request $request): Response
    {
        $user = $this->tokenStorage->getToken()?->getUser();

        if (null === $user) {
            return new Response();
        }

        $channelPools = [];

        foreach ($user->getChannelPools() as $channelPool) {
            $channelPools[] = $this->channelPoolRepository->find($channelPool->getId());
        }

        $html = $this->twig->render('@AkkiSyliusChannelSegmentationPlugin/Layout/_channelPoolsList.html.twig', [
            'channelPools' => $channelPools
        ]);

        return new Response($html);
    }
}