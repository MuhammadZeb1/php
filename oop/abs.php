<?php

abstract class Base {

abstract protected function calc($a,$b);
}

class Derived extends Base {
    public function calc($a,$b){
        return $a + $b;
    }
}
$obj = new Derived();
echo "Addition: ".$obj->calc(10,20)."<br>";