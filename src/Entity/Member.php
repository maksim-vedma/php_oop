<?php

namespace App\Entity;

// ajouter les props
class Member
{
    public function __construct(
        private string $firstname,
        private string $lastname,
        private string $email,
    ) {
    }

    // Props
    /* private string $firstname; */
    /* private string $lastname; */
    /* private string $email; */
    /**/
    /* public function __construct(string $firstname, string $lastname, string $email) */
    /* { */
    /*     $this->firstname = $firstname; */
    /*     $this->lastname = $lastname; */
        /* $this->setEmail($email); */
    /* } */


    // Methods
    public function getFirstname(): string
    {
        return $this->firstname;
    }

    public function setFirstname(string $firstname)
    {
        $this->firstname = $firstname;
    }

    public function getLastname(): string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname)
    {
        $this->lastname = $lastname;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email)
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->email = $email;
        }
    }

}
