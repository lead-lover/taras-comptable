<?php
require_once __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '/../classes/Pricing.php';
require_once __DIR__ . '/../classes/Catalog_Items.php';
require_once __DIR__ . '/../classes/DAO/CatalogItemsDAO.php';



use MongoDB\Client;
$uri = getenv('MONGO_URI') ?: 'mongodb://root:root@localhost:27017';
$client = new Client($uri);
$db = $client->selectDatabase("TarasComptableDB");

$item1 = new Catalog_Items(
null,
'Livre',
true,
new DateTimeImmutable('2025-11-10 09:00:00'),
['culture', 'papier'],
new Pricing(18.90, 0.0)
);

$item2 = new Catalog_Items(
null,
'Carte cadeau',
false,
new DateTimeImmutable('2025-11-12 14:00:00'),
[],
new Pricing(50.0, 0.1)
);


$catalogDAO = new CatalogItemsDAO($db);
echo "=======CREATE TEST=======";
$result_first_insert = $catalogDAO->create($item1);
var_dump($result_first_insert);
var_dump($catalogDAO->findByID($result_first_insert));
$result_second_insert = $catalogDAO->create($item2);
var_dump($result_second_insert);
var_dump($catalogDAO->findByID($result_second_insert));
echo "=======FIND ALL TEST=======";
var_dump(count($catalogDAO->findAll()));
echo "=======UPDATE TEST=======";
$item2_updated = new Catalog_Items(
$result_second_insert,
'Carte cadeau',
true,
new DateTimeImmutable('2025-11-20 08:00:00'),
['cadeau'],
new Pricing(50.0, 0.2)
);
var_dump($catalogDAO->update($item2_updated));
var_dump($catalogDAO->findByID($result_second_insert));
echo "=======DELETE TEST=======";
var_dump($catalogDAO->delete($result_first_insert));
var_dump($catalogDAO->delete($result_second_insert));
var_dump($catalogDAO->findByID($result_first_insert));
