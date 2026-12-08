<?php
// CPIT-405 Lab 10
// Name: Hassan Asiri
// Student ID: 2339657
// Task 2: class Professor extends Person (salary: Float, Teach())
// The arrow with the empty triangle in the diagram means inheritance.

require_once "Person.php";

class Professor extends Person
{
    private $salary;

    public function __construct($name, $salary)
    {
        parent::__construct($name); // Person keeps the name
        $this->salary = (float) $salary;
    }

    public function Teach()
    {
        return $this->getName() . " is teaching CPIT-405.";
    }

    public function getSalary()
    {
        return $this->salary;
    }
}
