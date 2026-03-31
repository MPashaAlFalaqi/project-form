<?php
class Person {
    public string $firstname;
public string $lastname;
public string $phone;
public string $email; 
public string $address;

    public function __construct(string $firstname, string $lastname, string $phone, string $email, string $address) {
        $this->firstname = $firstname;
$this->lastname  = $lastname;
$this->phone     = $phone;
$this->email     = $email; 
$this->address   = $address;
    }

    public function getFullName(): string {
        return $this->firstname . ' ' . $this->lastname;
    }
}