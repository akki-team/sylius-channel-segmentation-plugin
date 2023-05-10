<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form;

use Sylius\Bundle\ChannelBundle\Form\Type\ChannelChoiceType;
use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Sylius\Component\Channel\Model\ChannelInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

class ChannelPoolType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'constraints' => [
                    new NotBlank()
                ]
            ])
            ->add('name', TextType::class,
                [
                    'constraints' => [
                        new NotBlank()
                    ]
                ])
            ->add('channels', ChannelChoiceType::class, [
                'label' => 'akki_team.ui.channels',
                'expanded' => false,
                'multiple' => true,
                'choice_label' => function (ChannelInterface $channel) {
                    return $channel->getCode() . ' - ' . $channel->getName();
                }
            ]);
    }

    public function getBlockPrefix(): string
    {
        return 'akki_channel_pool';
    }
}
