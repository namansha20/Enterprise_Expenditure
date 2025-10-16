<?php
// Parent class (Super class)
class Animal {
    // Property
    public $name;

    // Constructor
    public function __construct($name) {
        $this->name = $name;
    }

    // Method
    public function makeSound() {
        echo "$this->name makes a sound.<br>";
    }
}

// Child class (Sub class) inherits from Animal
class Dog extends Animal {
    // Additional method specific to Dog
    public function makeSound() {
        echo "$this->name barks!<br>";
    }

    public function fetch() {
        echo "$this->name is fetching the ball!<br>";
    }
}

// Create an object of the subclass
$dog = new Dog("Buddy");

// Access inherited property and methods
$dog->makeSound(); // from subclass (overridden)
$dog->fetch();     // from subclass
?>