<?php

declare(strict_types=1);

namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Security;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\UserPoolContextInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Customer\CustomerInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Repository\User\ShopUserRepositoryInterface;
use Sylius\Bundle\UserBundle\Provider\AbstractUserProvider;
use Sylius\Component\Core\Model\ShopUser;
use Sylius\Component\User\Canonicalizer\CanonicalizerInterface;
use Sylius\Component\User\Repository\UserRepositoryInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Webmozart\Assert\Assert;

class UserByUserPoolProvider extends AbstractUserProvider
{
    /**
     * @var UserPoolContextInterface
     */
    private $userPoolContext;

    public function __construct(
        /** @var ShopUserRepositoryInterface $userRepository */
        UserRepositoryInterface $userRepository,
        CanonicalizerInterface $canonicalizer,
        UserPoolContextInterface $userPoolContext
    ) {
        parent::__construct(
            ShopUser::class,
            $userRepository,
            $canonicalizer
        );
        $this->userRepository = $userRepository;
        $this->canonicalizer = $canonicalizer;
        $this->userPoolContext = $userPoolContext;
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
