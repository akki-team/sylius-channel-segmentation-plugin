<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type\User;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type\ChannelPoolChoiceType;
use Sylius\Bundle\CoreBundle\Form\Type\User\AdminUserType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;

final class AdminUserTypeExtension extends AbstractTypeExtension
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('channelPools', ChannelPoolChoiceType::class);
    }

    public static function getExtendedTypes(): iterable
    {
        yield AdminUserType::class;
    }

}