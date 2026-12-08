<?php
// CPIT-405 Lab 10
// Name: Hassan Asiri
// Student ID: 2339657
// Task 2: class Person from the diagram (name: String, speak(), getName(): String)

class Person
{
    // "-" in the diagram means private
    private $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    public function speak()
    {
        return "Hello, my name is " . $this->name . ".";
    }

    public function getName()
    {
        return $this->name;
    }
}
