<?php

namespace App\Entity;

class Loan
{
    const LOAN_DURATION = "+2 weeks";

    public function __construct(
        private Member $member,
        private Book $book,
        private \DateTime $createdAt = new \DateTime(),
    ) {
    }

    public function getDueAt(): \DateTime
    {
        return (clone $this->createdAt)->modify(self::LOAN_DURATION);
    }

    public function isExpired(): bool
    {
        // Le prêt est en retard ? Oui ou non 
        return true;
    }
}
