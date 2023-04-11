<?php

namespace AkkiTeam\SyliusUserPoolsPlugin\Admin\Form;

use AkkiTeam\SyliusUserPoolsPlugin\Entity\UserPool\UserPool;
use Sylius\Bundle\ChannelBundle\Form\Type\ChannelType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\NotBlank;

final class ChannelTypeExtension extends AbstractTypeExtension
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('userPool', EntityType::class, [
            'label' => 'sylius.form.channel.user_pool',
            'required' => true,
            'choice_label' => 'name',
            'choice_value' => 'id',
            'class' => UserPool::class
        ]);
    }

    public static function getExtendedTypes(): iterable
    {
        yield ChannelType::class;
    }
}
