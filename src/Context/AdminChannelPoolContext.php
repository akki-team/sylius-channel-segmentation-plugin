<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Context;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Sylius\Component\Core\Model\AdminUserInterface;
use Symfony\Component\Security\Core\Security;

final class AdminChannelPoolContext implements AdminChannelPoolContextInterface
{
    public function __construct(
        private readonly Security $security
    )
    {
    }

    public function getChannelPools(): array
    {
        $user = $this->security->getUser();

        if (false === $user instanceof AdminUserInterface) {
            throw new \Exception("User is not an Admin user");
        }

        if (false === $user instanceof ChannelPoolsAwareInterface) {
            return [];
        }

        return $user->getChannelPools()->toArray();
    }

    public function hasChannelPools(): bool
    {
        return false === empty($this->getChannelPools());
    }


}