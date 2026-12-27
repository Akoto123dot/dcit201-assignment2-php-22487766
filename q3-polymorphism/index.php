<?php
declare(strict_types=1);

/*
 * Name: DORIS AGYEI
 * Student ID: 22487766
 * Question: 3 - Polymorphism
 */

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

// Checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

// Create payment methods
$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.0;
$totalFees = 0.0;

echo "CHECKOUT PAYMENT METHODS\n";
echo "-----------------------------\n";

// Process each payment
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";

    $totalFees += $method->getFee($amount);
}

// Display total fees
echo "-----------------------------\n";

printf("Total Fees: GHS %.2f\n", $totalFees);

// Test invalid mobile money number
try {
    $invalid = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money rejected: "
        . $e->getMessage() . "\n";
}