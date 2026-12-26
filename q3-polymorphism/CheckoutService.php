<?php
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CheckoutService
{
    /**
     * @param PaymentMethod[] $payments
     * @return string[]
     */
    public function processBatch(array $payments, float $amount): array
    {
        $receipts = [];
        foreach ($payments as $method) {
            if (!$method instanceof PaymentMethod) {
                throw new InvalidArgumentException('Invalid payment method.');
            }
            $receipts[] = $method->pay($amount);
        }

        return $receipts;
    }
}