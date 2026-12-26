<?php
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private readonly string $lastFourDigits,
        private readonly string $network = 'Visa'
    ) {
        if (!preg_match('/^\d{4}$/', $this->lastFourDigits)) {
            throw new InvalidArgumentException('Card last four digits must be 4 numeric digits.');
        }
    }

    public function getName(): string
    {
        return "{$this->network} Card";
    }

    public function pay(float $amount): string
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Payment amount must be greater than zero.');
        }

        return sprintf(
            'Paid GHS %.2f via %s [ending in %s]',
            $amount,
            $this->getName(),
            $this->lastFourDigits
        );
    }
}