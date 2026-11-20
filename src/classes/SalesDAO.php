<?php

require_once __DIR__ . '/vendor/autoload.php';

use MongoDB\Client;
use MongoDB\Collection;
use MongoDB\BSON\ObjectId;
use MongoDB\Driver\Exception\Exception as MongoDBException;

class SalesDAO {
    private $collection;
    public function __construct($collection){
        $this->collection = $collection;
    }
}