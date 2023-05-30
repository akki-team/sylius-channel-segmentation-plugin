<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

interface AdminUserContextInterface
{
    public function isSuperAdministrator(): bool;
}