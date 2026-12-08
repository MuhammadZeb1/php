<?php
 class base {

 public $name= "parant class"; 

//    public function show (){
//     echo "Name: ".$this->name."<br>";
//    }
 }

 class derived extends base {

    public $name = "child class"; 

    // public function show (){
    //     echo "Name: ".$this->name."<br>";
    //     echo "Age: ".$this->age."<br>";
    // }
 }

 $bas = new base();
 echo "Base class name: ".$bas->name."<br>";
?>
