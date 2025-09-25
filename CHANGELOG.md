# ChangeLog

## [1.14.3] - 25/09/2025

### Fixed

- fix: Ajout du cascade persist sur le ChannelPoolTrait afin de pouvoir créer un channelPool depuis l'entité persisté

## [1.14.2] - 01/08/2025

### Fixed

- fix: Correction d'un bug sur un mauvais typage du ChannelPool.

## [1.14.1] - 01/08/2025

### Fixed

- Correction d'un bug où le champ ChannelPool est inclus sur la page customer alors qu'il n'est pas dans le formulaire.

## [1.14.0] - 05/05/2025

### Added

- Ajout de la compatibilité Sylius 1.14

## [1.13.0] - 10/12/2024

### Added

- Ajout de la compatibilité Sylius 1.13

## [1.12.2] - 10/12/2024

### Fixed

- Correction d'un bug où il n'était plus possible d'utiliser le ChannelChoiceType en non multiple.

## [1.12.1] - 29/08/2024

### Fixed

- Correction d'un bug où la vérification des droits sur une entité ne fonctionne pas si l'entité n'existe pas.

## [1.12.0] - 12/06/2024

### Changed

- Le SettableChannelContext est désormais un décorateur afin de se déclencher avant le CachedPerRequestChannelContext

## [1.11.4] - 03/05/2024

### Changed

- Tous les filtres peuvent désormais être appliqué dans les requêtes de grid

## [1.11.3] - 21/03/2024

### Fixed

- Correction d'un bug où il était impossible de trouver le bon customer depuis l'Api
- Correction d'un bug où le channelPool n'est pas initialisé via l'api lors de la création d'un nouveau customer

## [1.11.2] - 14/02/2024

### Fixed

- Suppression du champs ChannelPool devenu inutile dans le formulaire d'édition d'un Customer

## [1.11.1] - 22/01/2024

### Fixed

- Correction typage des collections dans les traits

## [1.11.0] - 22/01/2024

### Changed

- Le UserChannelPoolProvider décore désormais le provider par défaut de Sylius.

## [1.10.3] - 19/01/2024

### Fixed

- Correction typage des collections dans les traits

## [1.10.2] - 08/01/2024

### Fixed

- Remise en place de la compatibilité Sylius 1.11
- Correction d'un bug où il était possible qu'un customer n'ait pas de ChannelPool d'associé si la commande est
  effectuée en mode GUEST

## [1.10.1] - 02/01/2024

### Fixed

- Correction d'un warning doctrine où la liaison entre l'entité Channel et ChannelPool était mal configurée

## [1.10.0] - 02/01/2024

### Added

- Ajout des attributs sur les traits doctrine en plus des annotations

### Changed

- Le plugin de segmentation n'est compatible uniquement qu'avec Sylius 1.12 minimum

## [1.9.0] - 28/11/2023

### Added

- Ajout de la compatibilité Sylius 1.12

## [1.8.0] - 09/10/2023

### Added

- Ajout de la possibilité d'utiliser un tableau de codes de channelPool sur les events de block sylius.

## [1.7.3] - 07/08/2023

### Fixed

- Correction d'un bug où le validator ne fonctionnait pas correctement lors de la modification d'une entité.

## [1.7.2] - 03/08/2023

### Fixed

- Suppression d'un assert inutile qui lance une exception quand on ne trouve pas de compte client à la connexion.

## [1.7.1] - 03/08/2023

### Fixed

- Correction d'un bug où on souhaitait charger le slugAwareMetadataLoader alors que la segmentation des slugs n'est pas
  activé.

## [1.7.0] - 02/08/2023

### Added

- Le slug peut désormais être segmenté en BDD et au niveau des formulaires.
- Le plugin est désormais capable de détecter le plugin bitbag/elasticsearch-plugin pour gérer la recherche du slug des
  taxons
- Amélioration du changement de context BO. On est maintenant redirigé sur le bon nom de domaine pour simplifier la
  gestion du context mais également la fonctionnalité d'impersonification

### Fixed

- Correction d'un bug où la recherche de dépendance ne fonctionnait plus si on en lançait plusieurs à la suite.

## [1.6.0] - 13/07/2023

### Added

- [SEG-6] Ajout du SettableChannelContext pour pouvoir modifier manuellement le channel d'exécution.

## [1.5.3] - 13/07/2023

### Fixed

- Correction d'un bug lorsque l'on souhaite récupérer le ChannelPool dans un context admin mais que l'utilisateur n'est
  pas connecté.

## [1.5.2] - 10/07/2023

### Changed

- Utilisation des validation_groups de Sylius

### Fixed

- Correction d'un bug où on pouvait perdre la liaison avec le ChannelPool en modifiant un Channel.

## [1.5.1] - 07/07/2023

### Fixed

- Correction d'un bug où le ChannelPool ne portait pas le ChannelsAwareInterface et permettait donc de modifier par
  exemple les comptes clients.
- Correction d'un bug qui déclenche une exception si le context est utilisé dans une commande car l'objet request est
  null.
- Correction d'une mauvaise liaison d'entité.

## [1.5.0] - 07/07/2023

### Added

- Mise en place d'un EventListener pour retirer les taxons dans l'arbre de taxons qui ne font pas parti du ChannelPool
  choisi.
- Ajout d'une contrainte sur le ChannelChoiceType pour forcer à sélectionner au moins un Channel.

## [1.4.3] - 04/07/2023

### Fixed

- Correction d'un bug où il n'était plus possible de modifier un channel car le champ ChannelPool n'est pas multiple.
- Suppression d'un event inutile sur la page de gestions d'un canal.

## [1.4.2] - 03/07/2023

### Fixed

- Correction d'un bug où il n'est plus possible d'accéder au grid front car la vérification du context n'est pas fait.

## [1.4.1] - 30/06/2023

### Fixed

- Correction d'un bug qui empêchait de modifier les pools de channels sur un administrateur depuis l'administration.
- Correction d'un bug qui faisait perdre les pools de channels d'un administrateur si un autre le modifiait (dans le cas
  où ils ne partagent pas les mêmes pools).

## [1.4.0] - 23/06/2023

### Added

- Ajout d'un event dispatcher sur les blocks pour pouvoir rajouter des informations dynamiquement via un EventListener.

### Changed

- Ajout automatique du tag "akki.sylius_channel_segmentation_plugin.grid.filtering.channel_pool_filters_applicator" sur
  l'interface ChannelFiltersApplicatorInterface

### Fixed

- Correction d'un bug où il n'était plus possible d'accéder à la modification d'un channel alors qu'on était dans le bon
  context.

## [1.3.1] - 20/06/2023

### Changed

- Tous les Context deviennent publiques.

## [1.3.0] - 20/06/2023

### Changed

- Le service Context devient publique.

### Fixed

- Correction d'un bug où il était possible de consulter des resources même si celle-ci étaient masquées mais en ayant l'
  url.
- Correction d'un bug où on ne regardait pas si on a déjà inspecté la ressource.

## [1.2.0] - 09/06/2023

### Added

- Mise en place de service de contexte pour récupérer le contexte en front ou admin

## [1.1.0] - 09/06/2023

### Added

- Ajout d'un validateur pour vérifier que l'on est dans le bon context

## [1.0.1] - 09/06/2023

### Fixed

- Correction d'un bug où tous les blocks sonata ayant un context "channel_pool" étaient masqués.

## [1.0.0] - 09/06/2023

### Added

- Ajout de la possibilité de choisir le contexte de Pool de Channel à utiliser dans le Back-office

### Changed

- Suppression du mode super admin

## [0.3.0] - 30/05/2023

### Added

- Ajout d'un provider pour trouver les resources liées à un Channel
- Mise en place de la sécurité grâce au provider
- Ajout d'un nouveau context "channel_pool" dans les blocks sonata pour définir si on l'affiche ou non en fonction du
  context.
- Ajout de commandes bash pour permettre la configuration du plugin
- Ajout d'une commande pour lier les clients aux channels
- Ajout d'une commande pour lier les taxons aux channels
- Les entités dans les grids sont désormais masquées si elles ne font pas partie du Pool de Channel de l'administrateur
- Ajout d'un mode super admin pour voir les entités qui n'auraient pas de channel de configuré.

## [0.2.0] - 15/05/2023

### Added

- Ajout de traits pour gérer les Pools

### Changed

- Passage du UserPool en ChannelPool

### Fixed

- Remise en place de l'inscription avec la notion de ChannelPool
- Remise en place du menu en BO
