<?php

class Calculation {
    public $a, $b,$c;

    public function  add (){
        $this-> c = $this->a + $this->b;
        return $this->c;
    }

     public function  sub (){
        $this-> c = $this->a + $this->b;
        return $this->c;
    }
}


$c1 = new Calculation();
$c1->a = 10;
$c1->b = 20;
echo "Addition: ".$c1->add()."<br>";
echo "Subtraction: ".$c1->sub()."<br>";
?>