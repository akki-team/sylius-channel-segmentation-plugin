<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Event;


final class TemplateBlockEvent
{
    public function __construct(
        private ?string $template,
        private ?array  $context,
    )
    {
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