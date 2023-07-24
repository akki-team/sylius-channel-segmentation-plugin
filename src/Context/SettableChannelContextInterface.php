<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Sylius\Component\Channel\Context\ChannelContextInterface;
use Sylius\Component\Core\Model\ChannelInterface;

interface SettableChannelContextInterface extends ChannelContextInterface
{
    public function setChannel(?ChannelInterface $channel): void;

    public function reset(): void;
}