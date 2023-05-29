<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Sylius\Bundle\ChannelBundle\Form\Type\ChannelChoiceType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ChannelChoiceTypeExtension extends AbstractTypeExtension
{
    public function __construct(
        private readonly AdminChannelContextInterface $adminChannelContext
    )
    {
    }

    public static function getExtendedTypes(): iterable
    {
        yield ChannelChoiceType::class;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefault('choices', fn(Options $options) => $this->adminChannelContext->getChannels());
    }

}