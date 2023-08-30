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
    private TokenStorageInterface $tokenStorage;
    private Environment $twig;
    private RepositoryInterface $channelPoolRepository;

    public function __construct(
        TokenStorageInterface $tokenStorage,
        Environment           $twig,
        RepositoryInterface   $channelPoolRepository
    )
    {
        $this->tokenStorage = $tokenStorage;
        $this->twig = $twig;
        $this->channelPoolRepository = $channelPoolRepository;
    }

    public function displayAction(Request $request): Response
    {
        $user = $this->tokenStorage->getToken()->getUser();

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
