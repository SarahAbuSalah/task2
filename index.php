<?php

class person{
    public $name ;
    public $address;
    public $age ;
}; 

$person1 = new person();
    $person1->name = "sarah";
    $person1->address = "Gaza";
    $person1->age = 23 ;

$person2 = new person();
    $person2->name = "laila";
    $person2->address = "gaza";
    $person2->age = 35 ;

echo $person1->name . " " . $person1->address . " " . $person1->age . "<br>";
echo $person2->name . " " . $person2->address . " " . $person2->age . "<br>";



// $person_name1 = "sarah";
// $person_address1 = "gaza";
// $person_age1 = 30 ;

// $person_name2 = "laila" ; 
// $person_address1 ="gaza" ;
// $person_age1 = 35 ;

?>