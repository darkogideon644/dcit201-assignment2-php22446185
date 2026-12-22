<?php
// Name: Darko Gideon  Student ID: 22446185
declare(strict_types=1);

require_once __DIR__ . '/Payments.php';

$methods = [
    new MobileMoney(Network::MTN, '0244123567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0;
foreach ($methods as $method) {
    echo checkout($method, 200), PHP_EOL;
    $totalFees += $method->getFee(200);
}
printf("Total fees: GHS %.2f\n", $totalFees);

try {
    new MobileMoney(Network::Telecel, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ', $e->getMessage(), PHP_EOL;
}