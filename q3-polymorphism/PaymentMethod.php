<?php
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function pay(float $amount): string;
}