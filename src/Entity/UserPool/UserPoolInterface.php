<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\UserPool;

use Doctrine\Common\Collections\Collection;

interface UserPoolInterface
{
    public function getId(): ?int;

    public function setId(?int $id): void;

    public function getName(): ?string;

    public function setName(?string $name): void;

    public function getChannels(): Collection;

    public function setChannels(Collection $channels): void;

    public function getCustomers(): Collection;

    public function setCustomers(Collection $customers): void;
}
