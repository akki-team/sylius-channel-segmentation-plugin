# Installation

Installez le plugin à votre projet Sylius avec la commande suivante :

```bash
$ composer require akki/sylius-channel-segmentation-plugin
```

\
Après l'installation, vérifiez que le plugin est bien déclaré dans votre projet dans le fichier `config/bundles.php`.
Si ce n'est pas le cas, ajoutez la ligne suivante dans le fichier :

```php
<?php

return [
    ...,
    Akki\Plugin\SyliusChannelSegmentationPlugin\AkkiSyliusChannelSegmentationPlugin::class => ['all' => true],
];
```

\
Importer dans le fichier `config/packages/_sylius.yaml` de votre Sylius la configuration du plugin en ajoutant la ligne
suivante :

```yaml
imports:
  - { resource: "@AkkiSyliusChannelSegmentationPlugin/Resources/config/config.yaml" }
```

Importer dans le fichier `config/routes/sylius_admin.yaml` de votre Sylius la configuration suivante :

```yaml
akki_channel_segmentation_plugin:
  resource: "@AkkiSyliusChannelSegmentationPlugin/Resources/config/routing.yaml"
```

Modifier également le provider par défaut pour les shop_user dans le fichier `config/packages/security.yaml` en
configurant de la manière suivante :

```yaml
security:
  enable_authenticator_manager: true
  providers:
    sylius_shop_user_provider:
      id: akki.sylius_channel_segmentation_plugin.security.user_channel_pool_provider
```

\
Installer la segmentation sur l'entité `App\Entity\Channel\Channel.php` :

```php
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolTrait;

class Channel extends BaseChannel implements ChannelPoolAwareInterface
{
    use ChannelPoolTrait;
}
```

\
Installer la segmentation sur l'entité `App\Entity\User\AdminUser.php` :

```php
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\AdminUser\AdminUserPoolableTrait;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolsAwareInterface;

class AdminUser extends BaseAdminUser implements ChannelPoolsAwareInterface
{
    use AdminUserPoolableTrait {
        AdminUserPoolableTrait::__construct as protected initializeChannelPoolsCollection;
    }

    public function __construct()
    {
        parent::__construct();
        $this->initializeChannelPoolsCollection();
    }
}
```

\
Installer la segmentation sur l'entité `App\Entity\Customer\Customer.php` :

```php
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Customer\CustomerPoolableTrait;
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Pool\ChannelPoolAwareInterface;

class Customer extends BaseCustomer implements ChannelPoolAwareInterface
{
    use CustomerPoolableTrait;
}
```

Ajouter la notion de Channel sur l'entité `App\Entity\Taxonomy\Taxon.php` :

```php
use Akki\Plugin\SyliusChannelSegmentationPlugin\Entity\Taxonomy\TaxonChannelsAwareTrait;
use Sylius\Component\Channel\Model\ChannelsAwareInterface;

class Taxon extends BaseTaxon implements ChannelsAwareInterface
{
    use TaxonChannelsAwareTrait {
        TaxonChannelsAwareTrait::__construct as protected initializeChannelsCollection;
    }
    
    public function __construct()
    {
        parent::__construct();
        $this->initializeChannelsCollection();
    }
}
```

\
Générer et exécuter les migrations

```bash
$ php bin/console doctrine:migrations:diff
$ php bin/console doctrine:migrations:migrate
```

\

Créer un pool de canaux et y associer un ou plusieurs canaux :

```bash
$ php bin/console akki:pool:create
```

Associer le pool de canaux à un administrateur :

```bash
$ php bin/console akki:pool:admin
```

_Il est possible de devenir "Super administrateur" si un compte administrateur a tous les canaux associés à son compte
via les pool de canaux.
Cela permet d'afficher des informations supplémentaires, comme des ressources qui ont la notion de canaux, mais où
celle-ci n'est pas définie._

Associer le pool de canaux aux clients déjà existant pour qu'ils puissent se connecter :

```bash
$ php bin/console akki:pool:customer
```

## Facultatif

Associer des taxons aux canaux d'un pool de canaux :

```bash
$ php bin/console akki:pool:taxon
```

