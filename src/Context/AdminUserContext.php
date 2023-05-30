<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Sylius\Component\Resource\Repository\RepositoryInterface;

final class AdminUserContext implements AdminUserContextInterface
{
    public function __construct(
        private readonly AdminChannelContextInterface $adminChannelContext,
        private readonly RepositoryInterface          $channelRepository
    )
    {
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