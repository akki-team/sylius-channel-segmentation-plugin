<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Validator;

use Sylius\Component\Customer\Model\Customer;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Mapping\ClassMetadata;
use Symfony\Component\Validator\Mapping\Loader\LoaderInterface;

class CustomerClassMetadataLoader implements LoaderInterface
{
    /**
     * @var string $customerClass
     */
    private $customerClass;

    public function __construct(string $customerClass)
    {
        $this->customerClass = $customerClass;
    }

    public function loadClassMetadata(ClassMetadata $metadata): bool
    {
        if ($metadata->getClassName() !== Customer::class) {
            return false;
        }

        /** @psalm-suppress InternalProperty */
        foreach ($metadata->constraints as $index => $constraint) {
            if (!$constraint instanceof UniqueEntity) {
                continue;
            }

            /** @psalm-suppress MissingPropertyType */
            if ((array) $constraint->fields === ['emailCanonical']) {
                unset($metadata->constraints[$index]);

                return true;
            }
        }

        return false;
    }
}
