<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Event;


final class TemplateBlockEvent
{
    private ?string $template;
    private ?array  $context;

    public function __construct(
        ?string $template,
        ?array  $context
    )
    {
        $this->template = $template;
        $this->context = $context;
    }

    public function getTemplate(): ?string
    {
        return $this->template;
    }

    public function setTemplate(?string $template): TemplateBlockEvent
    {
        $this->template = $template;
        return $this;
    }

    public function getContext(): ?array
    {
        return $this->context;
    }

    public function setContext(?array $context): TemplateBlockEvent
    {
        $this->context = $context;
        return $this;
    }

}
