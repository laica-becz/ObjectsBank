<?php
// : Zepeda, Bianca Ellise C.
// Section: WD-201 
class Customer
{
    public string $forename;
    public string $surname;
    public string $email;
    public string $password;
    public array $accounts;
    
    public function __construct($forename, $surname, $email, $password, array $accounts = []) 
    {
        $this->forename = $forename;
        $this->surname = $surname;
        $this->accounts = $accounts;
        $this->email = $email;
        $this->password = $password;
    }
    
    public function getFullName(): string 
    {
        return $this->forename . ' ' . $this->surname;
    }
}
?>
