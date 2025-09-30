<?php

namespace App\Entity;

class Book extends Media
{
    const PAGES_THRESHOLD = 500;

    public function __construct(
        string $title,
        string $author,
        int $year,
        private int $nbOfPages,
    ) {
        parent::__construct($title, $author, $year);
    }

    public function getNbOfPages(): int
    {
        return $this->nbOfPages;
    }

    public function setNbOfPages(int $nbOfPages)
    {
        $this->nbOfPages = $nbOfPages;
    }

    public function isLong(): bool
    {
        return $this->nbOfPages > self::PAGES_THRESHOLD;
    }

}
