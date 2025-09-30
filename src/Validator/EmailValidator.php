<?php

namespace App\Validator;

class EmailValidator
{
    public function __invoke(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
}
