<?php

class Dog{

    private $name;

    private $size;

    private $age;

    private $color;

    public function __construct( $name, $size , $age , $color )
    {
        $this->name = $name ;
        $this->size = $size ;
        $this->age = $age ;
        $this->color = $color ;
    }

    public function eat() {
           echo $this->name . "The Dog Is Eating!";
    }

    public function setName($name) {
        $this->name = $name ;
    }

    public function getName() {
        return $this->name ;
    }

};

$dog1 = new Dog(" dog1 " ," large " ," 10 " ," black " );
$dog1->setName("dog11");

var_dump($dog1) ; echo "<br>";
$dog1->eat(); echo "<br>";
echo $dog1->getName();
 
$dog2 = new Dog(" dog2 " ," x large " ," 40 " ," white " );
  
?>