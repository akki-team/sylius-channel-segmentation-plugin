# User pools plugin
## Installation

```bash
composer require akki-team/sylius-user-pools-plugin
```

Après l'installation, vous devez déclarer le bundle dans votre projet, en l'ajoutant au fichier `config/bundles.php`.

```php
[
    ...,
    AkkiTeam\SyliusUserPoolsPlugin\AkkiSyliusChannelSegmentationPlugin::class => ['all' => true],
];
```


Afin de segmenter les utilisateurs par pool d'utilisateur à la connexion, nous devons remplacer le provider de base dans le fichier `config/packages/security.yaml`.
```yaml
security:
    enable_authenticator_manager: true
    providers:
        sylius_shop_user_provider:
            id: akki.sylius_channel_segmentation_plugin.security.user_channel_pool_provider
```


On ajoute également la configuration plugin à notre projet dans le fichier `config/packages/_sylius.yaml`.
```yaml
imports:
    - { resource: "@AkkiSyliusChannelSegmentationPlugin/Resources/config/config.yaml" }
```

Pour utiliser la notion de segmentation par channel, il faut modifier les entités suivantes : 

### Channel

```php
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsTrait;

class Channel extends BaseChannel implements ChannelPoolsAwareInterface
{
    use ChannelPoolsTrait {
        ChannelPoolsTrait::__construct as protected initializeChannelPoolsCollection;
    }

    public function __construct()
    {
        $this->initializeChannelPoolsCollection();
        parent::__construct();
    }
}
```

### AdminUser

```php
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsTrait;

class AdminUser extends BaseAdminUser implements ChannelPoolsAwareInterface
{
    use ChannelPoolsTrait {
        ChannelPoolsTrait::__construct as protected initializeChannelPoolsCollection;
    }

    public function __construct()
    {
        $this->initializeChannelPoolsCollection();
        parent::__construct();
    }
}
```

**Attention: Chaque trait a un namespace propre à l'entité qu'il étend. Pour l'entité `Customer`, c'est `AkkiTeam\SyliusUserPoolsPlugin\Entity\User\HasUserPool`. Pour l'entité `Channel`, c'est `\AkkiTeam\SyliusUserPoolsPlugin\Entity\Channel\HasUserPool`.**

Enfin, on génère les migrations qui vont inscrire les modifications nécessaires dans la base de données.

De plus, il est fortement recommandé d'implémenter `AkkiTeam\SyliusUserPoolsPlugin\Entity\Customer\CustomerInterface` et `AkkiTeam\SyliusUserPoolsPlugin\Entity\Channel\ChannelInterface` sur les entités correspondantes afin de les typer correctement.

Enfin, on génère et on joue les migrations pour inscrire les modifications dans la base de données.
```bash
bin/console do:mi:mi
bin/console do:mi:di
```
