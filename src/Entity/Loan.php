<?php

namespace App\Entity;

use App\Enum\LoanStatus;

class Loan
{
    const LOAN_DURATION = "+2 weeks";

    public function __construct(
        private Member $member,
        private Media $media,
        private \DateTime $createdAt = new \DateTime(),
        public ?\DateTime $returnedAt = null,
    ) {
    }

    public function isReturned(): bool
    {
        return $this->returnedAt !== null;
    }

    public function getDueAt(): \DateTime
    {
        return (clone $this->createdAt)->modify(self::LOAN_DURATION);
    }

    public function isExpired(): bool
    {
        $dueAt = $this->getDueAt();
        $now = new \DateTime();

        return $now > $dueAt;
    }

    public function getStatus(): LoanStatus
    {
        if ($this->isReturned()) {
            return LoanStatus::RETURNED;
        } else if ($this->isExpired()) {
            return LoanStatus::LATE;
        } 

        return LoanStatus::ACTIVE;
    }
}
