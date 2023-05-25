<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

interface AdminChannelContextInterface
{
    public function getChannels(): array;

    public function hasChannels(): bool;
}
