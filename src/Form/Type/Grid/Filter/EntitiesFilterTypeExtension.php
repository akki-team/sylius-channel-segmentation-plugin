<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Form\Type\Grid\Filter;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Doctrine\ORM\EntityRepository;
use Sylius\Bundle\CoreBundle\Form\Type\Grid\Filter\EntitiesFilterType;
use Sylius\Component\Core\Model\ChannelInterface;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class EntitiesFilterTypeExtension extends AbstractTypeExtension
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
            ->setDefault('query_builder', function (EntityRepository $repository) {
                $qb = $repository->createQueryBuilder('c');

                if (true === $this->adminChannelContext->hasChannels()) {
                    $expression = $qb->expr()->in('c.id', array_map(static fn(ChannelInterface $channel) => $channel->getId(), $this->adminChannelContext->getChannels()));
                } else {
                    $expression = $qb->expr()->in('c.id', [0]);
                }

                return $qb->andWhere($expression);
            });
    }


    public static function getExtendedTypes(): iterable
    {
        yield EntitiesFilterType::class;
    }

}
