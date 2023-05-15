<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Form\UniqueChannelPoolType;
use Sylius\Bundle\ChannelBundle\Form\Type\ChannelType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;

final class ChannelTypeExtension extends AbstractTypeExtension
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('channelPool', UniqueChannelPoolType::class, [
                'required' => false,
            ]);
    }

    public static function getExtendedTypes(): iterable
    {
        yield ChannelType::class;
    }

}