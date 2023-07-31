# Segmentation des slugs

## Informations

Par défaut, le plugin modifie l'unicité des slugs pour toutes les entités implémentant l'interface ```Sylius\Component\Resource\Model\SlugAwareInterface``` afin de pouvoir avoir plusieurs slugs, mais dans des pools de canaux différents.

Cependant, il peut arriver dans certains cas (Merci Bitbag d'avoir racheté Sylius et de ne même pas être capable de suivre les règles élémentaires de conceptions), que vous souhaitiez désactiver cette fonctionnalité ou définir manuellement quelles entités doivent être impactées.

La marche a suivre est située ci-dessous.


### Désactiver la segmentation des slugs

Définir la configuration suivante dans votre projet :

```yaml
akki_sylius_channel_segmentation:
    slug_segmentation:
        enabled: false
```

### Redéfinir les classes de la segmentation

Si vous souhaitez appliquer la segmentation uniquement sur l'entité Taxon, voici un exemple pour réaliser cela :

```yaml
akki_sylius_channel_segmentation:
    slug_segmentation:
        enabled: true
        entities:
            - Sylius\Component\Taxonomy\Model\Taxon
```

