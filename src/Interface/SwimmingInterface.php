<?php

namespace App\Interface;

interface SwimmingInterface
{
    public function getSwimmingSpeed(): int;
    public function swim(): void;
}
