<?php
require_once __DIR__ . '/../../vendor/autoload.php';

require_once __DIR__ . '/../classes/Turnstile.php';
require_once __DIR__ . '/../classes/TrafficBreakdown.php';
require_once __DIR__ . '/../classes/Departament.php';
require_once __DIR__ . '/../classes/DailyReport.php';
require_once __DIR__ . '/../classes/DAO/DailyReportsDAO.php';



use MongoDB\Client;
$uri = getenv('MONGO_URI') ?: 'mongodb://root:root@localhost:27017';
$client = new Client($uri);
$db = $client->selectDatabase("TarasComptableDB");

$report1 = new DailyReport(
null,
new DateTimeImmutable('2025-11-15'),
false,
'admin',
845000,
[
new Department('Boutique', 520000, new TrafficBreakdown(12, [
new Turnstile('ADULT', 340),
new Turnstile('CHILD', 85),
])),
new Department('Restaurant', 325000, new TrafficBreakdown(4, [
new Turnstile('ADULT', 120),
])),
]
);


$reportDAO = new DailyReportsDAO($db);
echo "=======INSERT TEST=======";
$result_first_insert = $reportDAO->insert($report1);
var_dump($result_first_insert);
var_dump($reportDAO->findById($result_first_insert));
echo "=======FIND BY DATE TEST=======";
var_dump($reportDAO->findByDate('2025-11-15'));
echo "=======FIND ALL TEST=======";
var_dump(count($reportDAO->findAll()));
echo "=======UPDATE TEST=======";
$report1_updated = new DailyReport(
$result_first_insert,
new DateTimeImmutable('2025-11-15'),
true,
'admin',
845000,
$report1->getDepartements()
);
var_dump($reportDAO->update($report1_updated));
var_dump($reportDAO->findById($result_first_insert));
echo "=======DELETE TEST=======";
var_dump($reportDAO->delete($result_first_insert));
var_dump($reportDAO->findById($result_first_insert));
