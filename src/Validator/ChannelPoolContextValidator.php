<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Validator;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Enum\ChannelPoolEnumInterface;

final class ChannelPoolContextValidator implements ChannelPoolContextValidatorInterface
{
    public function __construct(
        private readonly AdminChannelPoolContextInterface $adminChannelPoolContext
    )
    {
    }

    public function validate(ChannelPoolEnumInterface $enum): bool
    {
        return $enum->getCode() === $this->adminChannelPoolContext->getChannelPool()->getCode();
    }

}