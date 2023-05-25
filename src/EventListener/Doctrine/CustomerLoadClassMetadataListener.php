<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener\Doctrine;

use Doctrine\ORM\Event\LoadClassMetadataEventArgs;
use Webmozart\Assert\Assert;

class CustomerLoadClassMetadataListener
{
    /**
     * @var string $customerClass
     */
    private $customerClass;

    public function __construct(string $customerClass)
    {
        $this->customerClass = $customerClass;
    }

    public function loadClassMetadata(LoadClassMetadataEventArgs $eventArgs): void
    {
        $classMetadata = $eventArgs->getClassMetadata();

        if ($classMetadata->getName() !== $this->customerClass || false === $classMetadata->hasAssociation('channelPool')) {
            return;
        }

        $emailMapping = $classMetadata->fieldMappings['email'];
        Assert::keyExists($emailMapping, 'columnName');

        $classMetadata->fieldMappings['email']['unique'] = false;
        $classMetadata->table['uniqueConstraints'][] = ['columns' => [
            $emailMapping['columnName'],
            $classMetadata->associationMappings['channelPool']['joinColumns'][0]['name'],
        ]];

        $emailCanonicalMapping = $classMetadata->fieldMappings['emailCanonical'];
        Assert::keyExists($emailCanonicalMapping, 'columnName');

        $classMetadata->fieldMappings['emailCanonical']['unique'] = false;
        $classMetadata->table['uniqueConstraints'][] = ['columns' => [
            $emailCanonicalMapping['columnName'],
            $classMetadata->associationMappings['channelPool']['joinColumns'][0]['name'],
        ]];
    }
}
