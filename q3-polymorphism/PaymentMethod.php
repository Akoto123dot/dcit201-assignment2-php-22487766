<?php
declare(strict_types=1);

/*
 * Name: DORIS AGYEI
 * Student ID: 22487766
 * Question: 3 - Polymorphism
 */

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}