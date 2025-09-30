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
Puis dans l'index.php:
```php
<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

// On peut à présent importer les classes par namepace.
use App\Entity\Book;
```

## Héritage et classes abstraites
TODO

## Static

### Méthodes statiques
TODO

### Constantes
Afin d'éviter les "magic numbers" (nombres essentiels à l'application mais parfois un peu opaques)
il peut être intéressant de mettre en place des constantes au niveau même des classes
```php
class Book
{
    // On définit une valeur globale à toute notre application
    const PAGES_THRESHOLD = 500;

        public function isLong(): bool
    {
        return $this->nbOfPages > self::PAGES_THRESHOLD;
    }
}

// On peut aussi s'en servir en dehors de la classe
echo Book::PAGES_THRESHOLD;
```

Par défaut, vous avez toujours une constante pour chaque classe se nommant "::class" et retournant
le nom complet de la classe elle-même.
```php
namespace App\Entity\Book;

class Book {}

echo Book::class; // retournera le namepace complet "App\Entity\Book"
```

## Magic Methods
Un emsemble de méthodes qui peuvent être définies sur un objet PHP et s'appellent automatiquement dans une condition précise.

### __construct
Se lance automatiquement à l'instantiation de l'objet quand on utilise la syntaxe "new".
```php
$instance = new Member(); // __construct est exécuté
$instance = new Member($param1, $param2);
```
