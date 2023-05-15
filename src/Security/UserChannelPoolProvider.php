<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Security;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\ChannelPoolContextInterface;
use Sylius\Bundle\UserBundle\Provider\AbstractUserProvider;
use Sylius\Component\Core\Model\ShopUserInterface;
use Sylius\Component\User\Canonicalizer\CanonicalizerInterface;
use Sylius\Component\User\Repository\UserRepositoryInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Webmozart\Assert\Assert;

final class UserChannelPoolProvider extends AbstractUserProvider
{
    private ChannelPoolContextInterface $channelPoolContext;

    public function __construct(
        UserRepositoryInterface     $userRepository,
        CanonicalizerInterface      $canonicalizer,
        ChannelPoolContextInterface $channelPoolContext,

    )
    {
        parent::__construct(ShopUserInterface::class, $userRepository, $canonicalizer);
        $this->channelPoolContext = $channelPoolContext;
    }

    protected function findUser(string $uniqueIdentifier): ?UserInterface
    {
        $channelPool = $this->channelPoolContext->getChannelPool();

        if (null === $channelPool) {
            return null;
        }

        /** @var ShopUserInterface[] $users */
        $users = $this->userRepository->findBy(['usernameCanonical' => $uniqueIdentifier]);
        $user = null;

        foreach ($users as $shopUser) {
            if (true === $shopUser->getCustomer()->hasChannelPool() && $channelPool === $shopUser->getCustomer()->getChannelPool()) {
                $user = $shopUser;
                break;
            }
        }

        Assert::notNull($user);

        return $user;
    }

}