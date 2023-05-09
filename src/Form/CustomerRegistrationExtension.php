<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\UserPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Customer\CustomerInterface;
use Sylius\Bundle\CoreBundle\Form\Type\Customer\CustomerRegistrationType;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

class CustomerRegistrationExtension extends AbstractTypeExtension
{

    /**
     * @var UserPoolContextInterface
     */
    private $userPoolContext;

    public function __construct(UserPoolContextInterface $userPoolContext)
    {
        $this->userPoolContext = $userPoolContext;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addEventListener(FormEvents::PRE_SET_DATA, function (FormEvent $event): void {
            /** @var CustomerInterface $customer */
            $customer = $event->getData();
            $customer->setUserPool($this->userPoolContext->getUserPool());
        });
    }

    public static function getExtendedTypes(): iterable
    {
        return [CustomerRegistrationType::class];
    }
}
