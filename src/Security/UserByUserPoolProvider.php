<?php

declare(strict_types=1);

namespace AkkiTeam\SyliusUserPoolsPlugin\Security;

use AkkiTeam\SyliusUserPoolsPlugin\Context\UserPoolContextInterface;
use AkkiTeam\SyliusUserPoolsPlugin\Entity\User\ShopUserInterface;
use AkkiTeam\SyliusUserPoolsPlugin\Repository\User\ShopUserRepositoryInterface;
use Sylius\Bundle\UserBundle\Provider\AbstractUserProvider;
use Sylius\Component\Core\Model\ShopUser;
use Sylius\Component\User\Canonicalizer\CanonicalizerInterface;
use Sylius\Component\User\Repository\UserRepositoryInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Webmozart\Assert\Assert;

class UserByUserPoolProvider extends AbstractUserProvider
{
    public function __construct(
        /** @var ShopUserRepositoryInterface $userRepository */
        protected UserRepositoryInterface $userRepository,
        protected CanonicalizerInterface $canonicalizer,
        private readonly UserPoolContextInterface $userPoolContext
    ) {
        parent::__construct(
            ShopUser::class,
            $userRepository,
            $canonicalizer
        );
    }

    protected function findUser(string $uniqueIdentifier): ?UserInterface
    {
        $user = $this->userRepository->findOneByUsernameCanonicalWithinUserPool(
            $uniqueIdentifier,
            $this->userPoolContext->getUserPool()
        );
        Assert::nullOrIsInstanceOf($user, UserInterface::class);

        return $user;
    }
}
