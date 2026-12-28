<?php

//Kwabena Apea Essah - 22477134
//Q2

declare(strict_types=1);

require_once 'Product.php';

class ElectronicItem extends Product {
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths) {
        parent::__construct($name, $price, $sku);
    }

    protected function getAdditionalDetails(): string {
        return parent::getAdditionalDetails() . " | Warranty: " . $this->warrantyMonths . " months";
    }
}
