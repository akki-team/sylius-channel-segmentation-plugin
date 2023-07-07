<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Doctrine\Common\Collections\Collection;
use Sylius\Bundle\ChannelBundle\Form\Type\ChannelChoiceType;
use Sylius\Component\Channel\Model\ChannelInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\Count;

final class ChannelChoiceTypeExtension extends AbstractTypeExtension
{
    private AdminChannelContextInterface $adminChannelContext;

    private RepositoryInterface $channelRepository;

    public function __construct(
        AdminChannelContextInterface $adminChannelContext,
        RepositoryInterface          $channelRepository
    )
    {
        $this->adminChannelContext = $adminChannelContext;
        $this->channelRepository = $channelRepository;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->addEventListener(FormEvents::SUBMIT, function (FormEvent $event) {

                /** @var Collection $collection */
                $collection = $event->getForm()->getData();

                //On récupère les channels qui ne sont pas connues du context de l'utilisateur connecté afin d'être sûr qu'ils soient bien pris en compte à la sauvegarde.
                $immutableChannels = array_filter($collection->toArray(), function (ChannelInterface $channel) {
                    return false === in_array($channel, $this->adminChannelContext->getChannels());
                });

                $event->setData(array_merge($event->getData(), $immutableChannels));
            });
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->setDefaults([
                'choices' => fn(Options $options) => $this->adminChannelContext->getChannels(),
                'constraints' => [
                    new Count(null, 1, null, null, null, null, null, null, ['sylius'])
                ]
            ]);
    }

    public static function getExtendedTypes(): iterable
    {
        yield ChannelChoiceType::class;
    }

}