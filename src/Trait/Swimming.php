<?php

namespace App\Trait;

trait Swimming
{
    private int $swimmingSpeed = 0;

    public function getSwimmingSpeed(): int
    {
        return $this->swimmingSpeeg;
    }

    public function swim(): void
    {
        echo "Je naaaaaage à {$this->swimmingSpeed} km/h";
    }
}
