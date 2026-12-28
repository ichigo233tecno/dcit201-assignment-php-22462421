<?php
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-01-15');
$tv = new ElectronicItem('Smart TV 43in', 2800.00, 'EL-001', 24);
$phone = new SmartPhone('Galaxy A55', 3500.00, 'SP-001', 12, 256);

foreach ([$rice, $milk, $tv, $phone] as $item) {
    echo $item->getSummary() . "\n";
}

$today = date('Y-m-d');
echo "\nToday: $today\n";
foreach ([$rice, $milk] as $food) {
    echo "{$food->getSku()}: " . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

$phone->applyDiscount(10);
echo "\nAfter 10% discount:\n{$phone->getSummary()}\n";

echo "\nSmartPhone instanceof Product: " . var_export($phone instanceof Product, true) . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
