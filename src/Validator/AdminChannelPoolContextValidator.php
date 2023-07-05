<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Validator;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Enum\ChannelPoolEnumInterface;

final class AdminChannelPoolContextValidator implements AdminChannelPoolContextValidatorInterface
{
    private AdminChannelPoolContextInterface $adminChannelPoolContext;

    public function __construct(
        AdminChannelPoolContextInterface $adminChannelPoolContext
    )
    {
        $this->adminChannelPoolContext = $adminChannelPoolContext;
    }

    public function validate(ChannelPoolEnumInterface $enum): bool
    {
        return $enum->getCode() === $this->adminChannelPoolContext->getChannelPool()->getCode();
    }

}
