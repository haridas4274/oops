<?php 

// Access Modifiers
/* 
public : Everywhere
private : Same class only
protected : Parent + Child
*/
class BankAccount {

    public string $backname = "HDFC"; 
    private int $bankCode = 7851283;
    protected float $balance = 0;

    public function deposit(float $amount): void
    {
        $this->balance += $amount;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }
    public function getPrivateCode(){
        return $this->bankCode;
    }
}
class User extends BankAccount{
    
   public function userDeposit(float $amount){
    $this->deposit($amount);
   }
   public function getBankName() : string{
     return $this->backname;
   }
   public function getBankBalance(){
       // return $this->getBalance(); 
    return $this->balance; // we can also access protected property directly in other class
   }
   public function getBankcode(){
    // return $this->bankCode;  //can't access private property in another class
    return $this->getPrivateCode(); 
   }
}
$user  = new User();
$user->userDeposit(2000);
echo $user->getBalance(); 
echo PHP_EOL;
echo $user->getBankName();
echo PHP_EOL;
echo $user->getBankBalance();
echo PHP_EOL;
echo $user->getBankcode();


$account = new BankAccount();
$account->deposit(5000);

//both are con't access directly
// echo $account->balance;
// echo $account->bankCode;
?>