<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\EventListener;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ContextInterface;
use Sylius\Bundle\ResourceBundle\Event\ResourceControllerEvent;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;
use Sylius\Component\Core\Model\TaxonInterface;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;

#[AsEventListener(event: 'sylius.taxon.index')]
final class TaxonTreeListener
{
    public function __construct(
        private readonly ContextInterface             $context,
        private readonly AdminChannelContextInterface $adminChannelContext
    )
    {
    }

    public function __invoke(ResourceControllerEvent $event): void
    {
        if (false === $this->context->isAdmin()) {
            return;
        }

        /** @var TaxonInterface[] $taxons */
        $taxons = $event->getSubject();

        foreach ($taxons as $taxon) {

            if (false === $taxon instanceof ChannelsAwareInterface) {
                continue;
            }

            $this->checkTaxon($taxon);
        }
    }

    private function checkTaxon(TaxonInterface $taxon): void
    {
        /** @var ChannelsAwareInterface[]|TaxonInterface[] $children */
        $children = $taxon->getChildren();

        foreach ($children as $child) {

            $exclude = true;

            foreach ($child->getChannels() as $channel) {
                if (true === $this->adminChannelContext->hasChannel($channel)) {
                    $exclude = false;
                    break;
                }
            }

            if (true === $exclude) {
                $taxon->removeChild($child);
                continue;
            }

            $this->checkTaxon($child);
        }
    }
}
