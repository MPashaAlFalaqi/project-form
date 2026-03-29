<?php
class Person {
    public string $firstname;
    public string $lastname;
    public string $phone;
    public string $address;

    public function __construct(string $firstname, string $lastname, string $phone, string $address) {
        $this->firstname = $firstname;
        $this->lastname  = $lastname;
        $this->phone     = $phone;
        $this->address   = $address;
    }

    public function getFullName(): string {
        return $this->firstname . ' ' . $this->lastname;
    }
}