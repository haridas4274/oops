<?php 

// Inheritance
class Employee
{
    public function work()
    {
        echo "Employee Working";
    }
}
class Developer extends Employee
{
}

$developer = new Developer();

$developer->work();