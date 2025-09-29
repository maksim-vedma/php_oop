<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use App\Entity\Member;

// Initiliazing new Members using the constructor
$bernard = new Member("bernard", "dupont", "bernard@google.com");
$charlotte = new Member("charlotte", "chevalier", "chacha@google.fr");

echo $bernard->getFirstname() . PHP_EOL;
echo $bernard->getEmail();

