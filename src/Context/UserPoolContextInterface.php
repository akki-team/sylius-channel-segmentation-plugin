<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Context;

use AkkiTeam\SyliusUserPoolsPlugin\Entity\UserPool\UserPoolInterface;

interface UserPoolContextInterface
{
    public function getUserPool(): UserPoolInterface;
}
