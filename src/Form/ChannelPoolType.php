<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

class ChannelPoolType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'label' => 'akki.channel_pool.code.label',
                'constraints' => [
                    new NotBlank()
                ]
            ])
            ->add('name', TextType::class, [
                'label' => 'akki.channel_pool.name.label',
                'constraints' => [
                    new NotBlank()
                ]
            ]);
    }

    public function getBlockPrefix(): string
    {
        return 'akki_channel_pool';
    }
}
