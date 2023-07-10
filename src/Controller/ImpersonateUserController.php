<?php
declare(strict_types=1);


namespace Akki\Plugin\SyliusChannelSegmentationPlugin\Controller;

use Akki\Plugin\SyliusChannelSegmentationPlugin\Context\AdminChannelPoolContextInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ImpersonateUserController
{
    private \Sylius\Bundle\AdminBundle\Controller\ImpersonateUserController $decorated;

    private AdminChannelPoolContextInterface $adminChannelPoolContext;

    public function __construct(
        \Sylius\Bundle\AdminBundle\Controller\ImpersonateUserController $decorated,
        AdminChannelPoolContextInterface                                $adminChannelPoolContext
    )
    {
        $this->decorated = $decorated;
        $this->adminChannelPoolContext = $adminChannelPoolContext;
    }

    public function impersonateAction(Request $request, string $username): Response
    {
        $channels = $this->adminChannelPoolContext->getChannelPool()->getChannels();

        foreach ($channels as $channel) {

            //Si on est là, c'est que le ChannelPool a un channel qui match avec le nom de domaine choisi. On peut donc se connecter en tant que le client souhaité.
            if ($request->getHost() === $channel->getHostname()) {
                return $this->decorated->impersonateAction($request, $username);
            }
        }

        //Si on est là, c'est que le nom de domaine sur lequel l'administrateur est connecté ne correspond à aucun des channels du ChannelPool choisit.
        //Cela permet d'éviter de se connecter avec un utilisateur dans la mauvaise boutique.

        $session = $request->getSession();
        $session->getFlashBag()->add('error', [
            'message' => 'sylius.customer.impersonate.failed_domain',
            'parameters' => ['%context%' => $this->adminChannelPoolContext->getChannelPool()->getName(), '%domain%' => $request->getHost()],
        ]);

        $redirectUrl = $request->headers->get('referer');

        return new RedirectResponse($redirectUrl);
    }
}