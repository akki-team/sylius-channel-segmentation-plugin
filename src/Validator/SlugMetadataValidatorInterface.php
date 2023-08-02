<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Validator;

interface SlugMetadataValidatorInterface
{
    public function validate(string $class): bool;
}