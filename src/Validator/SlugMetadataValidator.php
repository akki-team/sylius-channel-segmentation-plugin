<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Validator;

final class SlugMetadataValidator implements SlugMetadataValidatorInterface
{
    public function __construct(
        private readonly array $entities
    )
    {
    }

    public function validate(string $class): bool
    {
        if (in_array($class, $this->entities)) {
            return true;
        }

        $reflectionClass = new \ReflectionClass($class);

        foreach ($reflectionClass->getInterfaces() as $interface) {
            if (in_array($interface->getName(), $this->entities)) {
                return true;
            }
        }

        return false;
    }
}