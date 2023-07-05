<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Controller\Action;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RouterInterface;


final class SwitchChannelPoolContextAction
{
    private RepositoryInterface $channelPoolRepository;
    private RouterInterface     $router;

    public function __construct(
        RepositoryInterface $channelPoolRepository,
        RouterInterface     $router
    )
    {
        $this->channelPoolRepository = $channelPoolRepository;
        $this->router = $router;
    }

    public function __invoke(Request $request): Response
    {
        $code = $request->get('code');

        if (null === $code) {
            throw new \Exception("Bad channelPool code.");
        }

        /** @var ChannelPoolInterface $channelPool */
        $channelPool = $this->channelPoolRepository->findOneBy(['code' => $code]);

        if (null === $channelPool) {
            throw new \Exception("Bad channelPool code.");
        }

        $session = $request->getSession();
        $session->set('channel_pool', $channelPool->getCode());

        return new RedirectResponse($this->router->generate('sylius_admin_dashboard'));
    }
}
