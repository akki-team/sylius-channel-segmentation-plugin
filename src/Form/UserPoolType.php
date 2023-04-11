<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Form;

use Sylius\Bundle\ResourceBundle\Form\Type\AbstractResourceType;
use Sylius\Component\Core\Model\Channel;
use Sylius\Component\Resource\Metadata\Registry;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class UserPoolType extends AbstractResourceType
{
    public function __construct(
        string $dataClass,
        array $validationGroups = [],
        private readonly Registry $metadataRegistry
    ) {
        parent::__construct($dataClass, $validationGroups);
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $metadata = $this->metadataRegistry->get('sylius.channel');

        $builder
            ->add('name', TextType::class)
            ->add('channels', EntityType::class, [
                'label' => 'app.ui.channels',
                'class' => $metadata->getClass('model'),
                'multiple' => true
            ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_user_pool';
    }
}
