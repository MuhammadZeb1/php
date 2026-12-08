<?php

class cal {
    public $a, $b,$c;

    public function __construct($a, $b){
        $this->a = $a;
        $this->b = $b;
        return  $this->c = $this->a + $this->b;
    }
}

$c1 = new cal(10, 20);

echo "Addition: ".$c1->c."<br>";
?>