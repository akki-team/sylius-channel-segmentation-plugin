<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel\ChannelPoolInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Doctrine\Common\Collections\Collection;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Bridge\Doctrine\Form\DataTransformer\CollectionToArrayTransformer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

final class ChannelPoolChoiceType extends AbstractType
{
    private RepositoryInterface   $channelPoolRepository;
    private TokenStorageInterface $tokenStorage;

    public function __construct(
        RepositoryInterface   $channelPoolRepository,
        TokenStorageInterface $tokenStorage
    )
    {

        $this->channelPoolRepository = $channelPoolRepository;
        $this->tokenStorage = $tokenStorage;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if ($options['multiple']) {
            $builder->addModelTransformer(new CollectionToArrayTransformer());

            /** @var ChannelPoolsAwareInterface $user */
            $user = $this->tokenStorage->getToken()->getUser();
            /** @var ChannelPoolInterface[] $channelPools */
            $channelPools = $user->getChannelPools()->toArray();

            $builder
                ->addEventListener(FormEvents::SUBMIT, function (FormEvent $event) use ($channelPools) {
                    /** @var Collection $collection */
                    $collection = $event->getForm()->getData();

                    //On récupère les channelPools qui ne sont pas connues par l'utilisateur connecté afin d'être sûr qu'ils soient bien pris en compte à la sauvegarde.
                    $immutableChannelPools = array_filter($collection->toArray(), function (ChannelPoolInterface $channelPool) use ($channelPools) {
                        return false === in_array($channelPool, $channelPools);
                    });

                    $event->setData(array_merge($event->getData(), $immutableChannelPools));
                });

        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'choices' => function (Options $options): array {
                return $this->channelPoolRepository->findAll();
            },
            'choice_value' => 'code',
            'choice_label' => 'name',
            'choice_translation_domain' => false,
            'multiple' => true,
            'label' => 'akki.ui.channel_pool.label'

        ]);
    }

    public function getParent(): string
    {
        return ChoiceType::class;
    }

    public function getBlockPrefix(): string
    {
        return 'akki_channel_pool_choice';
    }
}
