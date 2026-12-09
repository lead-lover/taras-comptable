<?php
require_once __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '/../classes/Location.php';
require_once __DIR__ . '/../classes/PointOfSale.php';
require_once __DIR__ . '/../classes/DAO/PointsDAO.php';



use MongoDB\Client;
$uri = getenv('MONGO_URI') ?: 'mongodb://root:root@localhost:27017';
$client = new Client($uri);
$db = $client->selectDatabase("TarasComptableDB");

$point1 = new PointOfSale(
null,
'Boutique Lyon 1',
true,
new DateTimeImmutable('2024-03-01 09:00:00'),
120,
new Location('A', 0, 'Nord')
);

$point2 = new PointOfSale(
null,
'Restaurant Lyon 1',
false,
new DateTimeImmutable('2024-06-15 11:00:00'),
80,
new Location('B', 1, 'Sud')
);


$pointDAO = new PointsDAO($db);
echo "=======INSERT TEST=======";
$result_first_insert = $pointDAO->insert($point1);
var_dump($result_first_insert);
var_dump($pointDAO->findById($result_first_insert));
$result_second_insert = $pointDAO->insert($point2);
var_dump($result_second_insert);
var_dump($pointDAO->findById($result_second_insert));
echo "=======FIND BY NAME TEST=======";
var_dump($pointDAO->findByName('Boutique Lyon 1'));
echo "=======FIND ACTIVE TEST=======";
var_dump(count($pointDAO->findActive(true)));
var_dump(count($pointDAO->findActive(false)));
echo "=======FIND BY BUILDING TEST=======";
var_dump($pointDAO->findByBuilding('B'));
echo "=======FIND ALL TEST=======";
var_dump(count($pointDAO->findAll()));
echo "=======UPDATE TEST=======";
$point2_updated = new PointOfSale(
$result_second_insert,
'Restaurant Lyon 1',
true,
new DateTimeImmutable('2024-06-15 11:00:00'),
100,
new Location('B', 1, 'Sud')
);
var_dump($pointDAO->update($point2_updated));
var_dump($pointDAO->findById($result_second_insert));
echo "=======DELETE TEST=======";
var_dump($pointDAO->delete($result_first_insert));
var_dump($pointDAO->delete($result_second_insert));
var_dump($pointDAO->findById($result_first_insert));
