<?php 

// Encapsulation: Hide data and access through methods.
class BankAccount {
    private float $balance = 0;

    public function deposit(float $amount): void
    {
        $this->balance += $amount;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }
}

$account = new BankAccount();
// $account->balance; //can't access directly

$account->deposit(5000);

echo $account->getBalance();
?>