<?php
declare(strict_types=1);

class Product
{
    public function __construct(
        private readonly string $sku,
        protected string $name,
        protected float $price
    ) {
        if (trim($this->sku) === '') {
            throw new InvalidArgumentException('SKU cannot be empty.');
        }
        if (trim($this->name) === '') {
            throw new InvalidArgumentException('Product name cannot be empty.');
        }
        if ($this->price < 0) {
            throw new InvalidArgumentException('Price cannot be negative.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('[%s] %s - GHS %.2f', $this->sku, $this->name, $this->price);
    }
}