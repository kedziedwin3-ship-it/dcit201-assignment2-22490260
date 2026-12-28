<?php // Edwin Eyram Kedzi | 22490260 | Q2
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ) {}

    final public function getSku(): string { return $this->sku; }
    final public function getPrice(): float { return $this->price; }
    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}

class FoodItem extends Product
{
    public function __construct(string $name, float $price, string $sku, private string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool { return $today > $this->expiryDate; }
    public function getSummary(): string { return parent::getSummary() . " | Expires: {$this->expiryDate}"; }
}

class ElectronicItem extends Product
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths)
    {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string { return parent::getSummary() . " | Warranty: {$this->warrantyMonths}m"; }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string { return parent::getSummary() . " | Storage: {$this->storageGb}GB"; }
}