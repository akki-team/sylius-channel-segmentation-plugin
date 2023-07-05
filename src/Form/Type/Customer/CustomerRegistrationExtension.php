<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type\Customer;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;
use Sylius\Bundle\CoreBundle\Form\Type\Customer\CustomerRegistrationType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

class CustomerRegistrationExtension extends AbstractTypeExtension
{
    private ChannelPoolContextInterface $channelPoolContext;

    public function __construct(ChannelPoolContextInterface $channelPoolContext)
    {

        $this->channelPoolContext = $channelPoolContext;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event): void {
            /** @var ChannelPoolAwareInterface $customer */
            $customer = $event->getData();
            $customer->setChannelPool($this->channelPoolContext->getChannelPool());
        });
    }

    public static function getExtendedTypes(): iterable
    {
        return [CustomerRegistrationType::class];
    }
}
