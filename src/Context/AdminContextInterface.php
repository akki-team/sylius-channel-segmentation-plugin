<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;


interface AdminContextInterface
{
    public function isAdmin(): bool;
}
