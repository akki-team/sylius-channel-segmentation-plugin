<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Provider;

use Sylius\Component\Channel\Model\ChannelAwareInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Resource\Model\ResourceInterface;
use Symfony\Component\PropertyAccess\PropertyAccess;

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
            $this->stopInspection();
            return $resource;
        }

        $propertyAccessor = PropertyAccess::createPropertyAccessor();
        $reflection = new \ReflectionClass($resource);

        foreach ($reflection->getProperties() as $reflectionProperty) {
            $propertyName = $reflectionProperty->getName();

            if (false === $propertyAccessor->isReadable($resource, $propertyName)) {
                continue;
            }

            $value = $propertyAccessor->getValue($resource, $propertyName);

            if (false === $value instanceof ResourceInterface) {
                continue;
            }

            if (true === $this->isResourceAlreadyInspected($value)) {
                continue;
            }

            $resourceProvided = $this->provide($value);

            if (null !== $resourceProvided) {
                $this->stopInspection();
                return $resourceProvided;
            }
        }

        if (true === $this->isPrimaryResource($resource)) {
            $this->stopInspection();
        }

        return null;
    }

    private function addInspectedResource(ResourceInterface $resource): void
    {
        if (false === $this->isResourceAlreadyInspected($resource)) {
            $this->inspected[] = get_class($resource);
        }
    }

    private function stopInspection(): void
    {
        $this->inspected = [];
    }

    private function isResourceAlreadyInspected(ResourceInterface $resource): bool
    {
        return true === in_array(get_class($resource), $this->inspected);
    }

    private function isPrimaryResource(ResourceInterface $resource): bool
    {
        return false === empty($this->inspected) && get_class($resource) === $this->inspected[0];
    }
}