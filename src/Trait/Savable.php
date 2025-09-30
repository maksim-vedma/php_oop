<?php

namespace App\Trait;

use DateTime;

trait Savable
{
    private DateTime $createdAt;
    private ?DateTime $updatedAt;

    public function save(): void
    {
        echo "SAVED !!";
        $this->setUpdatedAt(new DateTime());
    }

    public function getCreatedAt(): DateTime
    {
        return $this->createdAt;
    }

    public function setCreatedAt(DateTime $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): DateTime
    {
        if (null === $this->updatedAt) {
            return $this->getCreatedAt();
        }

        return $this->updatedAt;
    }

    public function setUpdatedAt(DateTime $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }
}
