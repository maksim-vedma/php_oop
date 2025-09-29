<?php

namespace App\Entity;

class Book
{
    const PAGES_THRESHOLD = 500;

    public function __construct(
        private string $title,
        private string $author,
        private int $year,
        private int $nbOfPages,
    ) {
    }

    // Methods
    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title)
    {
        $this->title = $title;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function setAuthor(string $author)
    {
        $this->author = $author;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function setYear(int $year)
    {
        $this->year = $year;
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
