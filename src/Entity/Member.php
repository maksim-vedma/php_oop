<?php

namespace App\Entity;

use App\Trait\Savable;
use App\Validator\EmailValidator;
use JsonSerializable;

class Member implements JsonSerializable
{
    use Savable;

    public function __construct(
        private string $firstname,
        private string $lastname,
        private string $email,
    ) {
    }

    public function getFirstname(): string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname): void
    {
        $this->firstname = $firstname;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): void
    {
        $this->lastname = $lastname;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $validator = new EmailValidator();

        if ($validator($email)) {
            $this->email = $email;
        }
    }

    public function getFullname(): string
    {
        return strtoupper($this->getLastname()) . " " . $this->getFirstname();
    }

    public function loanMedia(Media $media): Loan
    {
        return new Loan($this, $media);
    }

    public function jsonSerialize(): array
    {
        return [
            'name' => $this->getFullname(),
            'email' => $this->getEmail(),
        ];
    }

}
