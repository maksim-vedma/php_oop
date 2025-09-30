<?php

abstract class LivingBeing 
{
    public function __construct(
        private int $lifespan,
    ) {
    }
}

class Human extends LivingBeing
{
    public function __construct(
        private string $firstname,
        private string $nom,
        private \DateTime $dateDeNaissance,
    ) {
    }
}

class Hero extends Human {
    public function __construct(
        string $prenom,
        string $nom,
        \DateTime $dateDeNaissance,
        private string $power,
        private string $heroName,
    ) {
        parent::__construct($prenom, $nom, $dateDeNaissance);
    }
}

$truc = new LivingBeing(5);

$batman = new Hero("Bruce", "Wayne", new DateTime(), "riche", "Batman");


