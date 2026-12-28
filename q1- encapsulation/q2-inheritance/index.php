<?php // Edwin Eyram Kedzi | 22490260 | Q2
require_once __DIR__ . '/Product.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.0, 'FD-001', '2026-01-01');
$milk = new FoodItem('Milk', 25.0, 'FD-002', '2027-06-01');
$tv = new ElectronicItem('TV', 2500.0, 'EL-010', 24);
$phone = new SmartPhone('Pixel', 4000.0, 'SP-001', 12, 256);

foreach ([$rice, $milk, $tv, $phone] as $item) echo $item->getSummary() . "\n";
var_dump($rice->isExpired('2026-12-28'), $milk->isExpired('2026-12-28'));
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";
var_dump($phone instanceof Product, get_parent_class($phone));