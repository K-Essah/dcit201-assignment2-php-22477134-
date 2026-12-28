<?php

//Kwabena Apea Essah - 22477134
//Q2

declare(strict_types=1);
require_once 'Product.php';
class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected string $expiryDate) {

        parent::__construct($name, $price, $sku);


        if (
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiryDate) ||
            !checkdate(
                (int) substr($expiryDate, 5, 2),
                (int) substr($expiryDate, 8, 2),
                (int) substr($expiryDate, 0, 4)
            )
        ) {
            throw new InvalidArgumentException(
                "Invalid expiry date."
            );
        }
    }

    public function isExpired(string $today): bool {
        return $this->expiryDate < $today;
    }

    protected function getAdditionalDetails(): string {
        return parent::getAdditionalDetails() . " | Expiry Date: " . $this->expiryDate;
    }
}
