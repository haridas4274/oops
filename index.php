<?php

// megic methods

class User
{
    public function __construct()
    {
        echo "Object Created";
    }
    public function __destruct()
    {
        echo "Object Destroyed";
    }
}

//  new User();
// echo PHP_EOL;

class Employee{
    private array $data = [];

    public function __set($property,string $value){
        $this->data[$property] = $value;
    }
    public function __get($property){
        return $property;
    }
    public function save(){
        return $this->data;
    }
}
$emp = new Employee();
$emp->name = "Haridas";
$emp->email = "haridasnamakkal@gmail.com";

print_r($emp->save());