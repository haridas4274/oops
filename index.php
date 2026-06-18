<?php 

// Class and Object
class User {
    public string $name;
    
    public function setName(string $name):void{
        $this->name = $name;
    }
    public function getName():string {
        return $this->name;
    }
}

$user = new User();
$user->setName('Haridas');
echo $user->getName();
?>