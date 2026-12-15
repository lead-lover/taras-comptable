<?php
require_once __DIR__ . '/../vendor/autoload.php';

foreach (glob(__DIR__ . '/classes/*.php') as $file) {
    require_once $file;
}
foreach (glob(__DIR__ . '/classes/DAO/*.php') as $file) {
    require_once $file;
}

$uri = getenv('MONGO_URI') ?: 'mongodb://root:root@localhost:27017';
$db = (new MongoDB\Client($uri))->selectDatabase('TarasComptableDB');

function e($value): string {
    return htmlspecialchars((string)$value);
}
