<?php

namespace App\Trait;

trait Flying
{
    private int $flyingSpeed = 0;

    public function getFlyingSpeed(): int
    {
        return $this->flyingSpeed;
    }

    public function fly(): void
    {
        echo "Je voooooole à {$this->flyingSpeed} km/h";
    }
}
