<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type\Customer;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;
use Sylius\Bundle\CoreBundle\Form\Type\Customer\CustomerCheckoutGuestType;
use Sylius\Component\Core\Model\CustomerInterface;
use Sylius\Component\Resource\Factory\FactoryInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

final class CustomerCheckoutGuestTypeExtension extends AbstractTypeExtension
{
    public function __construct(
        private readonly RepositoryInterface         $customerRepository,
        private readonly FactoryInterface            $customerFactory,
        private readonly ChannelPoolContextInterface $channelPoolContext,
    )
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->addEventListener(FormEvents::PRE_SUBMIT, function (FormEvent $event) {
                $form = $event->getForm();
                $data = $event->getData();

                $form->setData(null);


                if (!isset($data['email'])) {
                    return;
                }

                $channelPool = $this->channelPoolContext->getChannelPool();

                /** @var CustomerInterface|ChannelPoolAwareInterface|null $customer */
                $customer = $this->customerRepository->findOneBy(['email' => $data['email'], 'channelPool' => $channelPool->getId()]);

                // assign existing customer or create a new one
                if (null === $customer) {
                    /** @var CustomerInterface $customer */
                    $customer = $this->customerFactory->createNew();
                    $customer->setEmail($data['email']);
                }

                $customer->setChannelPool($channelPool);

                $form->setData($customer);
            });
    }

    public static function getExtendedTypes(): iterable
    {
        yield CustomerCheckoutGuestType::class;
    }

}