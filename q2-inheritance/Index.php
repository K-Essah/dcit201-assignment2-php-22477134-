<?php

//Kwabena Apea Essah - 22477134
//Q2

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

// Creating two food items
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-12-20");
$food2 = new FoodItem("Milk 1L", 35.00, "FD-002", "2027-06-30");

// Creating an electronic item
$electronic = new ElectronicItem("Wireless Headphones", 450.00, "EL-001", 12);

// Creating a smartphone
$phone = new SmartPhone("Samsung Galaxy", 3500.00, "SP-001", 24, 256);

// Printing product summaries
echo "PRODUCT SUMMARIES:" . PHP_EOL;
echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

// Checking expiry dates
echo PHP_EOL . "EXPIRY CHECK:" . PHP_EOL;
$today = "2026-12-28";
echo "Rice expired: ";
var_dump($food1->isExpired($today));
echo "Milk expired: ";
var_dump($food2->isExpired($today));

// Applying discount to smartphone
echo PHP_EOL . "SMARTPHONE DISCOUNT:" . PHP_EOL;
echo "Original price: GHS " . number_format($phone->getPrice(), 2) . PHP_EOL;
$phone->applyDiscount(10);
echo "Price after 10% discount: GHS " . number_format($phone->getPrice(), 2) . PHP_EOL;

// Printing updated summary
echo $phone->getSummary() . PHP_EOL;

// Test inheritance
echo PHP_EOL . "INHERITANCE TESTS:" . PHP_EOL;
echo "Is smartphone a Product? ";
var_dump($phone instanceof Product);
echo "Is smartphone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);
echo "Is smartphone a SmartPhone? ";
var_dump($phone instanceof SmartPhone);

// Checking immediate parent class
echo "SmartPhone parent class: " . get_parent_class($phone) . PHP_EOL;