<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Sylius\Component\Resource\Repository\RepositoryInterface;

final class AdminUserContext implements AdminUserContextInterface
{
    private AdminChannelContextInterface $adminChannelContext;
    private RepositoryInterface          $channelRepository;

    public function __construct(
        AdminChannelContextInterface $adminChannelContext,
        RepositoryInterface          $channelRepository
    )
    {
        $this->adminChannelContext = $adminChannelContext;
        $this->channelRepository = $channelRepository;
    }

    public function isSuperAdministrator(): bool
    {
        $channels = $this->channelRepository->findAll();

        foreach ($channels as $channel) {
            if (false === $this->adminChannelContext->hasChannel($channel)) {
                return false;
            }
        }

        return true;
    }


}
