<?php

namespace App\Entity;

use App\Interface\SwimmingInterface;
use App\Trait\Flying;
use App\Trait\Swimming;

class Duck implements SwimmingInterface
{
    use Swimming;
    use Flying;
}
