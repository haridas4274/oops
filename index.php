<?php

// Interface
interface PaymentGateway
{
    public function pay(float $amount): void;
}

class Stripe implements PaymentGateway
{
    public function pay(float $amount): void
    {
        echo "[Stripe API] Processing payment of $" . $amount . " securely." . PHP_EOL;
    }
}

class RazorPay implements PaymentGateway
{
    public function pay(float $amount): void
    {
        echo "[RazorPay Dashboard] Processing payment of ₹" . $amount . " locally." . PHP_EOL;
    }
}


class OrderProcessor
{
    private PaymentGateway $gateway;

    public function __construct(PaymentGateway $gateway)
    {
        $this->gateway = $gateway;
    }

    public function checkout(float $totalAmount): void
    {
        echo "Order placed successfully! Initiating payment transfer..." . PHP_EOL;
        
        $this->gateway->pay($totalAmount);
    }
}



$localGateway = new RazorPay();
$order1 = new OrderProcessor($localGateway);
$order1->checkout(450.00);

echo PHP_EOL; 

$globalGateway = new Stripe();
$order2 = new OrderProcessor($globalGateway);
$order2->checkout(19.99);

echo PHP_EOL;