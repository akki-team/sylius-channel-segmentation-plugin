<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Validator\Constraints;

use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

class UniqueChannelPoolEntity extends UniqueEntity
{
    public function validatedBy(): string
    {
        return UniqueChannelPoolEntityValidator::class;
    }
}