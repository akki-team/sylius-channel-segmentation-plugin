<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;
use Sylius\Bundle\ChannelBundle\Form\Type\ChannelChoiceType;
use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Sylius\Component\Resource\Repository\RepositoryInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Count;
use Symfony\Component\Validator\Constraints\NotBlank;

class ChannelPoolType extends AbstractResourceType
{
    private RepositoryInterface $channelRepository;

    private AdminChannelPoolContextInterface $adminChannelPoolContext;

    public function __construct(
        RepositoryInterface              $channelRepository,
        AdminChannelPoolContextInterface $adminChannelPoolContext,
        string                           $dataClass,
        array                            $validationGroups = []
    )
    {
        parent::__construct($dataClass, $validationGroups);

        $this->channelRepository = $channelRepository;
        $this->adminChannelPoolContext = $adminChannelPoolContext;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('code', TextType::class, [
                'label' => 'akki.channel_pool.code.label',
                'constraints' => [
                    new NotBlank(['groups' => $this->validationGroups])
                ]
            ])
            ->add('name', TextType::class, [
                'label' => 'akki.channel_pool.name.label',
                'constraints' => [
                    new NotBlank(['groups' => $this->validationGroups])
                ]
            ])
            ->add('channels', ChannelChoiceType::class,
                [
                    'expanded' => true,
                    'label' => 'sylius.ui.channels',
                    'choices' => $this->getChannels(),
                    'multiple' => true,
                    'constraints' => [
                        new Count(['min' => 1, 'groups' => $this->validationGroups])
                    ]
                ]
            );
    }

    public function getBlockPrefix(): string
    {
        return 'akki_channel_pool';
    }

    private function getChannels(): array
    {
        $channels = $this->channelRepository->findAll();

        return array_filter($channels, function (ChannelPoolAwareInterface $channel) {
            return false === $channel->hasChannelPool() || $channel->getChannelPool()->getId() === $this->adminChannelPoolContext->getChannelPool()->getId();
        });
    }
}
