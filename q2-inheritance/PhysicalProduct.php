<?php
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class PhysicalProduct extends Product
{
    public function __construct(
        string $sku,
        string $name,
        float $price,
        private readonly float $weightKg,
        private readonly float $shippingFee = 25.0
    ) {
        parent::__construct($sku, $name, $price);
        if ($this->weightKg < 0 || $this->shippingFee < 0) {
            throw new InvalidArgumentException('Weight and shipping fee must be non-negative.');
        }
    }

    public function getTotalPrice(): float
    {
        return $this->price + $this->shippingFee;
    }

    public function getSummary(): string
    {
        return sprintf(
            '%s (Physical: %.2f kg, Total w/ shipping: GHS %.2f)',
            parent::getSummary(),
            $this->weightKg,
            $this->getTotalPrice()
        );
    }
}