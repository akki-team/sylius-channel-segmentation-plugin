<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Registry;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Event\TemplateBlockEvent;
use Sylius\Bundle\UiBundle\Registry\TemplateBlock;
use Sylius\Bundle\UiBundle\Registry\TemplateBlockRegistryInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

final class EventDispatcherTemplateBlockRegistry implements TemplateBlockRegistryInterface
{
    private TemplateBlockRegistryInterface $decorated;
    private EventDispatcherInterface       $dispatcher;

    public function __construct(
        TemplateBlockRegistryInterface $decorated,
        EventDispatcherInterface       $dispatcher
    )
    {
        $this->decorated = $decorated;
        $this->dispatcher = $dispatcher;
    }

    public function all(): array
    {
        return $this->decorated->all();
    }

    public function findEnabledForEvents(array $eventNames): array
    {
        $blocks = $this->decorated->findEnabledForEvents($eventNames);

        foreach ($blocks as $key => $templateBlock) {

            $event = new TemplateBlockEvent(
                $templateBlock->getTemplate(),
                $templateBlock->getContext(),
            );

            $this->dispatcher->dispatch($event, 'akki.template_block.' . $templateBlock->getEventName() . '.' . $templateBlock->getName() . '.block');

            $blocks[$key] = $templateBlock
                ->overwriteWith(
                    new TemplateBlock(
                        $templateBlock->getName(),
                        $templateBlock->getEventName(),
                        $event->getTemplate(),
                        $event->getContext(),
                        $templateBlock->getPriority(),
                        $templateBlock->isEnabled()
                    )
                );

        }

        return $blocks;
    }

}
