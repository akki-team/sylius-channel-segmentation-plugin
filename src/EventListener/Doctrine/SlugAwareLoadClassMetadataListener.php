<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener\Doctrine;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Validator\SlugMetadataValidatorInterface;
use Doctrine\ORM\Event\LoadClassMetadataEventArgs;

final class SlugAwareLoadClassMetadataListener
{
    public function __construct(
        private readonly SlugMetadataValidatorInterface $validator
    )
    {
    }

    public function loadClassMetadata(LoadClassMetadataEventArgs $eventArgs): void
    {
        $classMetadata = $eventArgs->getClassMetadata();

        if (false === $this->validator->validate($classMetadata->getName())) {
            return;
        }

        if (false === array_key_exists('uniqueConstraints', $classMetadata->table)) {
            return;
        }

        $constraints = $classMetadata->table['uniqueConstraints'];

        foreach ($constraints as $key => $constraint) {
            foreach ($constraint['columns'] as $column) {
                if ($column === 'slug') {
                    unset($constraints[$key]);
                }
            }
        }

        $classMetadata->table['uniqueConstraints'] = $constraints;

    }
}