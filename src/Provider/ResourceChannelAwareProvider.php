<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Provider;

use Sylius\Component\Channel\Model\ChannelAwareInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Resource\Model\ResourceInterface;

final class ResourceChannelAwareProvider implements ResourceChannelAwareProviderInterface
{
    private array $inspected;

    public function __construct()
    {
        $this->inspected = [];
    }

    public function provide(ResourceInterface $resource): ?ResourceInterface
    {
        $this->addInspectedResource($resource);

        if (true === $resource instanceof ChannelsAwareInterface || true === $resource instanceof ChannelAwareInterface) {
            return $resource;
        }

        $reflection = new \ReflectionClass($resource);

        foreach ($reflection->getProperties() as $reflectionProperty) {
            $type = $reflectionProperty->getType();

            if (null === $type) {
                continue;
            }

            $typeReflection = new \ReflectionClass($type);

            if (false === $typeReflection->implementsInterface(ResourceInterface::class)) {
                continue;
            }

            $propertyValue = $reflectionProperty->getValue();

            if (true === $this->isResourceAlreadyInspected($propertyValue)) {
                continue;
            }

            return $this->provide($propertyValue);
        }

        return null;
    }

    private function addInspectedResource(ResourceInterface $resource): void
    {
        if (false === $this->isResourceAlreadyInspected($resource)) {
            $this->inspected[] = get_class($resource);
        }
    }

    private function isResourceAlreadyInspected(ResourceInterface $resource): bool
    {
        return true === in_array(get_class($resource), $this->inspected);
    }
}