<?php
require_once __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '/../classes/Metrics.php';
require_once __DIR__ . '/../classes/AccessEvent.php';
require_once __DIR__ . '/../classes/DAO/AccessEventsDAO.php';



use MongoDB\Client;
$uri = getenv('MONGO_URI') ?: 'mongodb://root:root@localhost:27017';
$client = new Client($uri);
$db = $client->selectDatabase("TarasComptableDB");

$event1 = new AccessEvent(
null,
'TURNSTILE',
'T-01',
'P-1',
new DateTimeImmutable('2025-11-15 10:30:00'),
true,
new Metrics('ADULT', false, 0.98)
);

$event2 = new AccessEvent(
null,
'CAMERA',
'C-04',
'P-2',
new DateTimeImmutable('2025-11-15 11:05:00'),
false,
new Metrics('CHILD', true, 0.72)
);


$accessEventDAO = new AccessEventsDAO($db);
echo "=======CREATE TEST=======";
$result_first_insert = $accessEventDAO->create($event1);
var_dump($result_first_insert);
var_dump($accessEventDAO->getById($result_first_insert));
$result_second_insert = $accessEventDAO->create($event2);
var_dump($result_second_insert);
var_dump($accessEventDAO->getById($result_second_insert));
echo "=======GET ALL TEST=======";
var_dump(count($accessEventDAO->getAll()));
echo "=======UPDATE TEST=======";
$event1_updated = new AccessEvent(
$result_first_insert,
'TURNSTILE',
'T-01',
'P-1',
new DateTimeImmutable('2025-11-15 10:30:00'),
false,
new Metrics('ADULT', false, 0.98)
);
var_dump($accessEventDAO->update($event1_updated));
var_dump($accessEventDAO->getById($result_first_insert));
echo "=======DELETE TEST=======";
var_dump($accessEventDAO->delete($accessEventDAO->getById($result_first_insert)));
var_dump($accessEventDAO->delete($accessEventDAO->getById($result_second_insert)));
var_dump($accessEventDAO->getById($result_first_insert));
