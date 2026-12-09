<?php
require_once __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '/../classes/AppliedRate.php';
require_once __DIR__ . '/../classes/TaxDetails.php';
require_once __DIR__ . '/../classes/Item.php';
require_once __DIR__ . '/../classes/Point.php';
require_once __DIR__ . '/../classes/Sale.php';
require_once __DIR__ . '/../classes/DAO/ReceiptDAO.php';



use MongoDB\Client;
$uri = getenv('MONGO_URI') ?: 'mongodb://root:root@localhost:27017';
$client = new Client($uri);
$db = $client->selectDatabase("TarasComptableDB");

$tva55 = new AppliedRate('TVA_5_5', 5.5);
$tva20 = new AppliedRate('TVA_20', 20.0);
$shopLyon = new Point('P-1', 'Boutique Lyon 1');
$shopWeb  = new Point('P-2', 'Boutique online 1');

$sale1 = new Sale(
null,
'R-2026-11-24-132145',
false,
new DateTimeImmutable('2025-11-15 10:30:00'),
2150,
[
new Item('I-1', 'Cafe',      2, 250,  new TaxDetails(false, [$tva55])),
new Item('I-2', 'Croissant', 3, 120,  new TaxDetails(false, [$tva55])),
new Item('I-3', 'Maison',       1, 129000000, new TaxDetails(false, [$tva20])),
],
$shopLyon
);

$sale2 = new Sale(
null,
'R-2026-08-24-132145',
true,
new DateTimeImmutable('2025-11-18 21:05:00'),
6890,
[
new Item('I-4', 'Livre',        1, 1890, new TaxDetails(false, [$tva55])),
new Item('I-5', 'Carte cadeau', 1, 5000, new TaxDetails(true,  [])),
],
$shopWeb
);

$sale3 = new Sale(
null,
'R-2026-07-24-132545',
false,
new DateTimeImmutable('2025-10-02 16:45:00'),
3980,
[
new Item('I-6', 'repas', 1, 3500, new TaxDetails(false, [$tva55, $tva20])),
new Item('I-7', 'Eau',      6, 80,   new TaxDetails(false, [$tva55])),
],
$shopLyon
);


$saleDAO = new ReceiptDAO($db);
echo "=======FIRST TEST=======";
$result_first_insert = $saleDAO->insert($sale1);
var_dump($result_first_insert);
var_dump($saleDAO->findById($result_first_insert));
echo "=======SECOND TEST=======";
$result_second_insert = $saleDAO->insert($sale2);
var_dump($result_second_insert);
var_dump($saleDAO->findById($result_second_insert));
echo "=======THIRD TEST=======";
$result_third_insert = $saleDAO->insert($sale3);
var_dump($result_third_insert);
var_dump($saleDAO->findById($result_third_insert));
echo "=======FIND ALL TEST=======";
var_dump(count($saleDAO->findAll()));
echo "=======FIND BY RECEIPT NUMBER TEST=======";
var_dump($saleDAO->findByReceiptNumber('R-2026-11-24-132145'));
echo "=======FIND BY POINT TEST=======";
var_dump(count($saleDAO->findByPoint('P-1')));
echo "=======FIND ONLINE TEST=======";
var_dump(count($saleDAO->findOnline(true)));
var_dump(count($saleDAO->findOnline(false)));
echo "=======FIND BETWEEN DATES TEST=======";
var_dump(count($saleDAO->findBetweenDates(new DateTimeImmutable('2025-11-01'), new DateTimeImmutable('2025-11-30'))));
echo "=======UPDATE TEST=======";
$sale1_updated = new Sale(
$result_first_insert,
'R-2026-11-24-132145',
true,
new DateTimeImmutable('2025-11-15 10:30:00'),
2150,
$sale1->getAllItems(),
$shopWeb
);
var_dump($saleDAO->update($sale1_updated));
var_dump($saleDAO->findById($result_first_insert));
echo "=======DELETE TEST=======";
var_dump($saleDAO->delete($result_first_insert));
var_dump($saleDAO->delete($result_second_insert));
var_dump($saleDAO->delete($result_third_insert));
var_dump($saleDAO->findById($result_first_insert));
