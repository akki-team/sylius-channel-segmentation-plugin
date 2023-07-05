<?php

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Validator;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Enum\ChannelPoolEnumInterface;

final class ChannelPoolContextValidator implements ChannelPoolContextValidatorInterface
{
    private ChannelPoolContextInterface $channelPoolContext;

    public function __construct(
        ChannelPoolContextInterface $channelPoolContext
    )
    {
        $this->channelPoolContext = $channelPoolContext;
    }

    public function validate(ChannelPoolEnumInterface $enum): bool
    {
        return $enum->getCode() === $this->channelPoolContext->getChannelPool()->getCode();
    }

}
