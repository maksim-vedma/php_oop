<?php

declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use App\Entity\Book;
use App\Entity\Duck;
use App\Entity\Media;
use App\Entity\Member;
use App\Entity\Movie;
use App\Entity\Music;
use App\Enum\LoanStatus;
use App\Trait\Savable;

// Liste des membres (Members) ========================
$bernard = new Member("Bernard", "Dupont", "bernard@google.com");
$charlotte = new Member("Charlotte", "Chevalier", "chacha@google.fr");

// Liste des livres (Books) ===========================
$hp = new Book(
    title: "Harry Potter",
    year: 1998,
    author: "JK Rowling",
    nbOfPages: 200
);

$lotr = new Book("Lord of the Rings", "Tolkien", 1960, 700);

// Liste des Movies
$fightClub = new Movie("Fight Club", "David Fincher", 1999, 139 * 60);
$inception = new Movie("Inception", "Christopher Nolan", 2010, 148 * 60);

// Liste des Musiques
$daddyCool = new Music("Daddy Cool", "Boney M", 1976, 208);
$bohemianRap = new Music("Bohemian Rhapsody", "Queen", 1975, 360);

$duck = new Duck();

/* $bernard->save(); */

/* $lotr->save(); */
/* $fightClub->save(); */

$json = json_encode($bernard);

echo $json;

$decode = json_decode($json);

var_dump($decode);







