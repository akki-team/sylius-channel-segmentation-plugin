<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form;

use Sylius\Bundle\ChannelBundle\Form\Type\ChannelChoiceType;
use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class UserPoolType extends AbstractResourceType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class)
            ->add('channels', ChannelChoiceType::class, [
                'label' => 'akki_team.ui.channels',
                'expanded' => true,
                'multiple' => true
            ]);
    }

    public function getBlockPrefix(): string
    {
        return 'akkiteam_user_pool';
    }
}
