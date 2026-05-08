<?php

require "connectionDB.php";

class Department{

    public $id;
    public $name;
    public $description;
   
//------------------------ Add Function ------------------------//

    public function add($name , $description , $connection){
         $sql = "INSERT INTO departments VALUES (null , '$name' , '$description')";
         mysqli_query($connection , $sql);
        }    

//------------------------ Show Function ------------------------//

     public function show($id , $connection){
        $sql = "SELECT * FROM departments WHERE id = $id";
        $result = mysqli_query($connection , $sql);
        
        if(mysqli_num_rows($result) == 0){
            return null;
        }

        $row = mysqli_fetch_assoc($result);
            $this->id = $row['id'];
            $this->name = $row['name'];
            $this->description = $row['description'];
}                     

//------------------------ Edit Function //------------------------

     public function edit($id , $name , $description , $connection){
         $sql = "UPDATE departments SET name = '$name', description = '$description' WHERE id = $id";
         mysqli_query($connection , $sql);
     }

//------------------------ Delete Function //------------------------

    public function delete($id , $connection){
         $sql = "DELETE FROM departments WHERE id = $id";
         mysqli_query($connection , $sql);
    }
}

$department1 = new Department();

$department1->add("Engineering" , "Engineering Descriptions" , $conn1->getConnection());

$department1->show(1 , $conn1->getConnection()); 
echo " Before Edit / The ID Number is " . $department1->id . " And The Department Name Is :  " . $department1->name . "<br><br>";


$department1->edit(1 , "Design" , "Design Descriptions" , $conn1->getConnection());

$department1->show(1 , $conn1->getConnection());
echo " After Edit / The ID Number Is " . $department1->id . " And The Department Name Is :  " . $department1->name ;

// // Delete
// //$department1->delete(1 , $conn1->getConnection());

?>