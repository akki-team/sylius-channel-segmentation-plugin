<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Provider;

use Sylius\Component\Resource\Model\ResourceInterface;

/**
 * Ce provider permet de trouver (ou non) si la resource passée en paramètre a un channel de défini ou non.
 * Si ce n'est pas le cas, il va regarder les propriétés de la resource et chercher parmi les ResourceInterface liées car
 * certaines resources ont la notion de channel sur une jointure (par exemple : PaymentInterface n'a pas de channel, mais est lié à OrderInterface, qui lui est lié à un channel).
 *
 */
interface ResourceChannelAwareProviderInterface
{
    public function provide(ResourceInterface $resource): ?ResourceInterface;
}