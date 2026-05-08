<?php

interface EmployeeInterface{
    public function calculateSalary();
}

class Employee implements EmployeeInterface {

    public $name;

    public $address;

    public $phone;

    public $email;

    public $salary;

    public function calculateSalary(){
        return 0;
    }

}

class FullTimeEmployee extends Employee{

    public $salary;

    public function __construct( $name , $address ,$email , $phone , $salary )
    {
        $this->name = $name ;
        $this->address = $address ;
        $this->phone = $phone ;
        $this->phone = $email ;
        $this->salary = $salary ;
    }

    public function calculateSalary(){
        return $this->salary;
    }

}

class PartTimeEmployee extends Employee{

    public $hours;

    public $hourRate;

    public function __construct( $name , $address ,$email , $phone , $hours , $hourRate )
    {
        $this->name = $name ;
        $this->address = $address ;
        $this->phone = $phone ;
        $this->phone = $email ;
        $this->salary = $hours ;
        $this->salary = $hourRate ;
    }

    public function calculateSalary(){
        return $this->hours = $this->hourRate;
    }

}

$ftm1 = new FullTimeEmployee("sarah" , "gaza" , "sarah@gmail.com" , "05999999" , 5000); echo "<br>" ;
echo $ftm1->calculateSalary(); echo "<br>" ;
var_dump($ftm1); echo "<br>" ;



$ptm1 = new FullTimeEmployee("laila" , "gaza" , "laila@gmail.com" , "05999999" , 50 , 30); echo "<br>" ;
echo $ptm1->calculateSalary(); echo "<br>" ;
var_dump($ptm1); echo "<br>" ;


?>