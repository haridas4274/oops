<?php 

// Method Overriding
class Employee
{
    public $name = "Hari"; 
    public function role()
    {
        echo "Employee";
    }
}

class Developer extends Employee
{
    public $name = "Das";
    public function role()
    {
        echo "PHP Developer";
    }
}

$dev = new Developer();

$dev->role();
echo PHP_EOL;
echo $dev->name;
