<?php

trait Hello {
    public function sayHello(){
        echo "Hello from trait";
    }
}

class MyClass {
    use Hello;
}

$obj = new MyClass();
$obj->sayHello();
?>