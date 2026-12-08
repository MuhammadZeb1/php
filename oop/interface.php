<?php

interface parant1 {
    function add($a,$b);  
}

interface parant2 {
    function sub($a,$b);  
}

class Child implements parant1,parant2 {
    public function add($a,$b){
        return $a + $b;
    }

    public function sub($a,$b){
        return $a - $b;
    }
}

$obj = new Child();
echo "Addition: ".$obj->add(10,20)."<br>";
echo "Subtraction: ".$obj->sub(10,20)."<br>";