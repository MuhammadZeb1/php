<?php

class Employee {

public $name,$age,$salary;

public function __construct($name,$age,$salary){
    $this-> name = $name;
    $this->age = $age;
    $this->salary = $salary;
}

public function display(){
    echo "Name: ".$this->name."<br>";
    echo "Age: ".$this->age."<br>";
    echo "Salary: ".$this->salary."<br>";
}
}
$emp1 = new Employee("John", 30, 50000);
$emp1->display();

class Manager extends Employee {
    public $department;

    public function __construct($name, $age, $salary, $department) {
        parent::__construct($name, $age, $salary);
        $this->department = $department;
    }

    public function display() {
        parent::display();
        echo "Department: ".$this->department."<br>";
    }
}
$mgr1 = new Manager("Alice", 35, 70000, "Sales");
$mgr1->display();
?>