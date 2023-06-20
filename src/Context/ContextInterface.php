<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

interface ContextInterface
{
    public function isAdmin(): bool;
}