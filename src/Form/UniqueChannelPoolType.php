<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type\ChannelPoolChoiceType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class UniqueChannelPoolType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if (true === $options['multiple']) {
            throw new \Exception(self::class . ' can not be multiple. Please use ' . ChannelPoolChoiceType::class . ' instead');
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'multiple' => false,
            'required' => false,
        ]);
    }


    public function getParent(): string
    {
        return ChannelPoolChoiceType::class;
    }
}