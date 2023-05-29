<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Twig;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

final class ChannelPoolExtension extends AbstractExtension
{
    public function __construct(
        private readonly AdminChannelContextInterface $adminChannelContext
    )
    {
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('filter_by_channel_pools', [$this, 'filterByChannelPools'])
        ];
    }

    public function filterByChannelPools($taxons): array
    {
        $filtered = [];

        foreach ($taxons as $taxon) {

            if (false === $taxon instanceof ChannelsAwareInterface) {
                throw new \Exception("Taxon need to be an instance of " . ChannelsAwareInterface::class . ". Please, read Readme.md");
            }

            foreach ($taxon->getChannels() as $channel) {
                if (true === $this->adminChannelContext->hasChannel($channel)) {
                    $filtered[] = $taxon;
                    break;
                }
            }
        }

        return $filtered;
    }
}