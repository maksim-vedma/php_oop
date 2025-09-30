<?php

namespace App\Entity;

class Movie extends Media
{
    public function __construct(
        string $title,
        string $author,
        int $year,
        private int $duration,
    ) {
        parent::__construct($title, $author, $year);
    }

    public function getDuration()
    {
        return $this->duration;
    }
    
    public function setDuration(int $duration)
    {
        $this->duration = $duration;
    }

    public function getDetails(): string
    {
        return "Titre du film: {$this->title}, Année de sortie: {$this->year}, Réalisateur: {$this->author}";
    }
}
