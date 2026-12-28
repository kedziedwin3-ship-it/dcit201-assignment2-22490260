<?php // Edwin Eyram Kedzi | 22490260 | Q3
require_once __DIR__ . '/PaymentMethod.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB'),
];
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, 200.0) . "\n";
    $totalFees += $method->getFee(200.0);
}
echo "Total fees: " . number_format($totalFees, 2) . "\n";

try {
    new MobileMoney(Network::MTN, '12345');
} catch (Throwable $e) {
    echo $e->getMessage() . "\n";
}