<?php
declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use BitBag\SyliusElasticsearchPlugin\Context\TaxonContextInterface;
use BitBag\SyliusElasticsearchPlugin\Exception\TaxonNotFoundException;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Core\Model\TaxonInterface;
use Sylius\Component\Locale\Context\LocaleContextInterface;
use Sylius\Component\Taxonomy\Repository\TaxonRepositoryInterface;
use Symfony\Component\HttpFoundation\RequestStack;

final class TaxonContext implements TaxonContextInterface
{
    public function __construct(
        private readonly RequestStack                $requestStack,
        private readonly TaxonRepositoryInterface    $taxonRepository,
        private readonly LocaleContextInterface      $localeContext,
        private readonly ChannelPoolContextInterface $channelPoolContext,
    )
    {
    }

    public function getTaxon(): TaxonInterface
    {
        $slug = $this->requestStack->getCurrentRequest()->get('slug');
        $localeCode = $this->localeContext->getLocaleCode();

        $qb = $this->taxonRepository->createListQueryBuilder();

        /** @var TaxonInterface[] $taxons */
        $taxons = $qb
            ->andWhere('o.enabled = :enabled')
            ->andWhere('translation.slug = :slug')
            ->andWhere('translation.locale = :locale')
            ->setParameter('slug', $slug)
            ->setParameter('locale', $localeCode)
            ->setParameter('enabled', true)
            ->getQuery()
            ->getResult();

        if (true === empty($taxons)) {
            throw new TaxonNotFoundException();
        }

        $channelPool = $this->channelPoolContext->getChannelPool();

        $taxons = array_filter($taxons, function (TaxonInterface $taxon) use ($channelPool) {

            if (false === $taxon instanceof ChannelsAwareInterface) {
                return false;
            }

            foreach ($taxon->getChannels() as $channel) {
                if (true === $channelPool->hasChannel($channel)) {
                    return true;
                }
            }

            return false;
        });

        if (1 !== count($taxons)) {
            throw new TaxonNotFoundException();
        }

        return reset($taxons);
    }

}