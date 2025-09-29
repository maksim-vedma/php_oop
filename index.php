<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use App\Entity\Book;
use App\Entity\Loan;
use App\Entity\Member;

// Liste des membres (Members) ========================
$bernard = new Member("Bernard", "Dupont", "bernard@google.com");
$charlotte = new Member("charlotte", "chevalier", "chacha@google.fr");

// Liste des livres (Books) ===========================
$hp = new Book("Harry Potter", "JK Rolling", 1998, 200);
$lotr = new Book("Lord of the Rings", "Tolkien", 1960, 700);

// Faire en sorte que Bernard EMPRUNTE un livre

$loan = new Loan($bernard, $hp);

// L'afficher convenablement
echo $loan->getDueAt()->format("d-m-Y");

echo "Un gros livre doit avoir au moins " . Book::PAGES_THRESHOLD  . " pages !";

