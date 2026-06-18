<?php 

// Constructor
class User {
    public string $name;
    
    public function __construct(string $name)
    {
        $this->name = $name; 
    }
}
$user = new User('Haridas');
echo $user->name;
?>