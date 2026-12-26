<?php
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class DigitalProduct extends Product
{
    public function __construct(
        string $sku,
        string $name,
        float $price,
        private readonly string $fileFormat,
        private readonly float $fileSizeMb
    ) {
        parent::__construct($sku, $name, $price);
        if ($this->fileSizeMb < 0) {
            throw new InvalidArgumentException('File size cannot be negative.');
        }
    }

    public function getSummary(): string
    {
        return sprintf(
            '%s (Digital: %s, %.1f MB)',
            parent::getSummary(),
            $this->fileFormat,
            $this->fileSizeMb
        );
    }
}