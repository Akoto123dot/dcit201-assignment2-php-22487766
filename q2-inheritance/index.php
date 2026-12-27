<?php
declare(strict_types=1);

/*
 * name: DORIS AGYEI
 * Student ID: 22487766
 * Question: 2 - Inheritance
  */

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

// Create two food items
$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.0,
    "FD-001",
    "2027-06-30"
);

$milk = new FoodItem(
    "Fresh Milk",
    25.0,
    "FD-002",   "2026-01-15"
);

// Create electronic item
$laptop = new ElectronicItem(
    "HP Laptop",
    4500.0,
    "EL-001",
    24
);
// Create smartphone
$phone = new SmartPhone(
    "Samsung Galaxy",
    3000.0,
    "SP-001",
    12,
    128
);

// Display products
echo "CAMPUS SHOP PRODUCTS\n";
echo "-----------------------------\n";

$products = [$rice, $milk, $laptop, $phone];

foreach ($products as $product) {
    echo $product->getSummary() . "\n";
}

// Check food expiry
$today = "2026-12-26";

echo "\nFOOD EXPIRY CHECK\n";
echo "-----------------------------\n";

echo "Jasmine Rice expired: "
    . ($rice->isExpired($today) ? "Yes" : "No") . "\n";

echo "Fresh Milk expired: "
    . ($milk->isExpired($today) ? "Yes" : "No") . "\n";

// Apply smartphone discount
echo "\nSMARTPHONE DISCOUNT\n";
echo "-----------------------------\n";

echo "Before discount: "
    . $phone->getSummary() . "\n";

$phone->applyDiscount(10.0);

echo "After 10% discount: "
    . $phone->getSummary() . "\n";

// Demonstrate inheritance
echo "\nINHERITANCE CHECK\n";
echo "-----------------------------\n";

echo "SmartPhone instanceof Product: "
    . ($phone instanceof Product ? "Yes" : "No") . "\n";

echo "SmartPhone instanceof ElectronicItem: "
    . ($phone instanceof ElectronicItem ? "Yes" : "No") . "\n";

echo "Direct parent class: "
    . get_parent_class($phone) . "\n";

// Test invalid discount
try {
    $phone->applyDiscount(150.0);
} catch (InvalidArgumentException $e) {
    echo "Invalid discount rejected: "
        . $e->getMessage() . "\n";
}