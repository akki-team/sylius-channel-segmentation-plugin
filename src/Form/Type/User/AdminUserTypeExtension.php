<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type\User;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type\ChannelPoolChoiceType;
use Sylius\Bundle\CoreBundle\Form\Type\User\AdminUserType;
use Sylius\Component\Core\Model\AdminUserInterface;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Validator\Constraints\Count;

final class AdminUserTypeExtension extends AbstractTypeExtension
{
    private TokenStorageInterface $tokenStorage;

    private array $validationGroups;

    public function __construct(
        TokenStorageInterface $tokenStorage,
        array                 $validationGroups = []
    )
    {
        $this->tokenStorage = $tokenStorage;
        $this->validationGroups = $validationGroups;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        /** @var AdminUserInterface|ChannelPoolsAwareInterface $user */
        $user = $this->tokenStorage->getToken()->getUser();

        $channelPools = $user->getChannelPools();

        if (true === $channelPools->isEmpty()) {
            return;
        }

        $builder
            ->add('channelPools', ChannelPoolChoiceType::class, [
                'choices' => $user->getChannelPools(),
                'constraints' => [
                    new Count(['min' => 1, 'groups' => $this->validationGroups])
                ]
            ]);
    }

    public static function getExtendedTypes(): iterable
    {
        yield AdminUserType::class;
    }

}
