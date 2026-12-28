<?php

//Kwabena Apea Essah - 22477134
//Q3

declare(strict_types=1);

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'Checkout.php';

//One object for each payment method
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

//Payment amount
$amount = 200.00;
$totalFees = 0.0;

//Process each payment
echo "CHECKOUT RESULTS:" . PHP_EOL;
foreach ($payments as $payment) {
    echo checkout($payment, $amount) . PHP_EOL;
    $totalFees += $payment->getFee($amount);
}

//Display total fees
echo PHP_EOL . "TOTAL FEES: GHS " . number_format($totalFees, 2) . PHP_EOL;

//Test invalid mobile money number
echo PHP_EOL . "TESTING INVALID PHONE NUMBER:" . PHP_EOL;
try {
    $invalidPayment = new MobileMoney(Network::MTN, "123456");
    echo "Payment created successfully." . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . PHP_EOL;
}