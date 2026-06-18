<?php 

// Abstract Class
abstract class Payment
{
     public float $balance = 0;
     abstract public function pay(float $amount);
}

class RazorPay extends Payment
{
    public function pay(float $amount)
    {
        $this->balance += $amount; 
        echo "Paid {$amount} using RazorPay";
    }
}

$payment = new RazorPay();

$payment->pay(1000);

echo PHP_EOL;
echo $payment->balance;