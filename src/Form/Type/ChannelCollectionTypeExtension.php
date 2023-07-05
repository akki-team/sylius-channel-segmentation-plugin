<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Sylius\Bundle\CoreBundle\Form\Type\ChannelCollectionType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class ChannelCollectionTypeExtension extends AbstractTypeExtension
{
    private AdminChannelContextInterface $adminChannelContext;

    public function __construct(
        AdminChannelContextInterface $adminChannelContext
    )
    {
        $this->adminChannelContext = $adminChannelContext;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefault('entries', $this->adminChannelContext->getChannels());
    }

    public static function getExtendedTypes(): iterable
    {
        yield ChannelCollectionType::class;
    }

}
