<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Validator;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Enum\ChannelPoolEnumInterface;

interface ChannelPoolContextValidatorInterface
{
    public function validate(ChannelPoolEnumInterface $enum): bool;
}