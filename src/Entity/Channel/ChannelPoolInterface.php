<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Channel;

use Sylius\Component\Resource\Model\ResourceInterface;

interface ChannelPoolInterface extends ResourceInterface
{
    public function getCode(): ?string;

    public function setCode(string $code): void;

    public function getName(): ?string;

    public function setName(string $name): void;
}
