<?php
require_once __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '/../classes/Recent_reward.php';
require_once __DIR__ . '/../classes/Loyalty_card.php';
require_once __DIR__ . '/../classes/Client.php';
require_once __DIR__ . '/../classes/DAO/ClientsDAO.php';


$uri = getenv('MONGO_URI') ?: 'mongodb://root:root@localhost:27017';
$mongoClient = new MongoDB\Client($uri);
$db = $mongoClient->selectDatabase("TarasComptableDB");

$client1 = new Client(
null,
'Marie',
'Dupont',
new DateTimeImmutable('1990-04-12'),
true,
1520.50,
new Loyalty_card('LC-0001', 340, [
new Recent_reward('Cafe offert', new DateTimeImmutable('2025-11-02 08:15:00')),
new Recent_reward('-10% boutique', new DateTimeImmutable('2025-11-14 17:40:00')),
])
);

$client2 = new Client(
null,
'Paul',
'Martin',
new DateTimeImmutable('2001-09-30'),
false,
89.90,
new Loyalty_card('LC-0002', 15, [])
);


$clientDAO = new ClientsDAO($db);
echo "=======CREATE TEST=======";
$result_first_insert = $clientDAO->create($client1);
var_dump($result_first_insert);
var_dump($clientDAO->findById($result_first_insert));
$result_second_insert = $clientDAO->create($client2);
var_dump($result_second_insert);
var_dump($clientDAO->findById($result_second_insert));
echo "=======FIND ALL TEST=======";
var_dump(count($clientDAO->findAll()));
echo "=======UPDATE TEST=======";
$client2_updated = new Client(
$result_second_insert,
'Paul',
'Martin',
new DateTimeImmutable('2001-09-30'),
true,
1250.00,
new Loyalty_card('LC-0002', 200, [
new Recent_reward('Cafe offert', new DateTimeImmutable('2025-11-20 09:00:00')),
])
);
var_dump($clientDAO->update($client2_updated));
var_dump($clientDAO->findById($result_second_insert));
echo "=======DELETE TEST=======";
var_dump($clientDAO->delete($result_first_insert));
var_dump($clientDAO->delete($result_second_insert));
var_dump($clientDAO->findById($result_first_insert));
