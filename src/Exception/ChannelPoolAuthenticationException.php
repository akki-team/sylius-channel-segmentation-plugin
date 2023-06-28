<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Exception;

use Symfony\Component\Security\Core\Exception\AuthenticationException;

class ChannelPoolAuthenticationException extends AuthenticationException
{
    public function getMessageKey(): string
    {
        return 'Your account has no channel pool. Please contact an administrator.';
    }
}