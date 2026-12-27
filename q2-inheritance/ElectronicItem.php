<?php
declare(strict_types=1);

/*
 * Name: DORIS AGYEI
 * Student ID: 22487766
 * Question: 2 - Inheritance
 */

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
     float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    // Display electronic item details
    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Warranty: "
            . $this->warrantyMonths
            . " months";
    }
}