<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Validator;

use Sylius\Component\Customer\Model\CustomerInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Mapping\ClassMetadata;
use Symfony\Component\Validator\Mapping\Loader\LoaderInterface;

class CustomerClassMetadataLoader implements LoaderInterface
{
    public function loadClassMetadata(ClassMetadata $metadata): bool
    {
        if (!in_array(CustomerInterface::class, $metadata->getReflectionClass()->getInterfaceNames())) {
            return false;
        }

        foreach ($metadata->constraints as $constraint) {
            if (!$constraint instanceof UniqueEntity) {
                continue;
            }

            if ($constraint->fields === 'email' || $constraint->fields === 'emailCanonical') {
                $constraint->fields = ['email', 'emailCanonical', 'channelPool'];

                return true;
            }
        }

        return false;
    }
}
