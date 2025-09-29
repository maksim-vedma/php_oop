# Php OOP

## Setup
Bien qu'il soit possible d'importer du code php via "require/include", nous allons plutôt utiliser
l'autoload de composer pour nous simplifier la vie.

```shell
# On initialise le projet avec composer pour
# générer le compsoser.json et l'autoload.php
composer init
```

Editer le fichier "composer.json" pour avoir le namespace "App\";
```yaml
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    },
}
```

```shell
# Pour remettre à jour l'autoload avec le nouveau namespace
composer dump-autoload
```

