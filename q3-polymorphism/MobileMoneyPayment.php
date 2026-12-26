<?php
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class MobileMoneyPayment implements PaymentMethod
{
    public function __construct(
        private readonly string $provider,
        private readonly string $phoneNumber
    ) {
        if (trim($this->provider) === '' || trim($this->phoneNumber) === '') {
            throw new InvalidArgumentException('Provider and phone number are required.');
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->provider})";
    }

    public function pay(float $amount): string
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Payment amount must be greater than zero.');
        }

        return sprintf(
            'Paid GHS %.2f via %s [%s]',
            $amount,
            $this->getName(),
            $this->phoneNumber
        );
    }
}