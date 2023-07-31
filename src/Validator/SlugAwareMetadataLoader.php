<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Validator;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Validator\Constraints\UniqueChannelPoolEntity;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Mapping\ClassMetadata;
use Symfony\Component\Validator\Mapping\Loader\LoaderInterface;

final class SlugAwareMetadataLoader implements LoaderInterface
{
    public function __construct(
        private readonly SlugMetadataValidatorInterface $validator
    )
    {
    }

    public function loadClassMetadata(ClassMetadata $metadata): bool
    {
        if (false === $this->validator->validate($metadata->getClassName())) {
            return false;
        }

        if (false === $metadata->hasConstraints()) {
            return false;
        }

        $constraints = $metadata->constraints;

        foreach ($constraints as $key => $constraint) {
            if (true === $constraint instanceof UniqueEntity && in_array('slug', $constraint->fields)) {
                unset($constraints[$key]);
                $constraints[] = new UniqueChannelPoolEntity(
                    $constraint->fields,
                    $constraint->message,
                    $constraint->service,
                    $constraint->em,
                    $constraint->entityClass,
                    $constraint->repositoryMethod,
                    $constraint->errorPath,
                    $constraint->ignoreNull,
                    $constraint->groups,
                    $constraint->payload,
                );
            }
        }

        $constraintsByGroup = $metadata->constraintsByGroup;

        foreach ($constraintsByGroup as $group => $contraintsGroup) {
            foreach ($contraintsGroup as $key => $constraint) {
                if (true === $constraint instanceof UniqueEntity && in_array('slug', $constraint->fields)) {
                    unset($constraintsByGroup[$group][$key]);
                    $constraintsByGroup[$group][] = new UniqueChannelPoolEntity(
                        $constraint->fields,
                        $constraint->message,
                        $constraint->service,
                        $constraint->em,
                        $constraint->entityClass,
                        $constraint->repositoryMethod,
                        $constraint->errorPath,
                        $constraint->ignoreNull,
                        $constraint->groups,
                        $constraint->payload,
                    );
                }
            }
        }

        $metadata->constraints = $constraints;
        $metadata->constraintsByGroup = $constraintsByGroup;

        return false;
    }

}