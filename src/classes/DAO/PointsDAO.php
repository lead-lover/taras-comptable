<?php
use MongoDB\BSON\ObjectId;
use MongoDB\Collection;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Driver\Exception\Exception as MongoException;

class PointsDAO{
    private Collection $collection;
    public function __construct(MongoDB\Database $db){
        $this->collection = $db->selectCollection('Points');
    }
    public function findById(string $id): ?PointOfSale{
        return $this->findOneBy(['_id' => new ObjectId($id)]);
    }
    public function findAll(): array{
        return $this->findManyBy([]);
    }
    public function insert(PointOfSale $point): ?string{
        try {
            $result = $this->collection->insertOne($this->toDocument($point));
        } catch (MongoException $e) {
            return null;
        }
        return (string)$result->getInsertedId();
    }
    public function update(PointOfSale $point): bool{
        if ($point->getId() !== null) {
            try {
                $result = $this->collection->replaceOne(['_id' => new ObjectId($point->getId())],
                    $this->toDocument($point));
            } catch (MongoException $e) {
                return false;
            }
            if ($result->getMatchedCount() == 0) {
                return false;
            }
            return true;
        }
        return false;
    }
    public function delete(string $id): bool{
        $result = $this->collection->deleteOne(['_id' => new ObjectId($id)]);
        if ($result->getDeletedCount() == 1) {
            return true;
        }
        return false;
    }
    public function findByName(string $name): ?PointOfSale{
        return $this->findOneBy(['name' => $name]);
    }
    public function findActive(bool $isActive): array{
        return $this->findManyBy(['is_active' => $isActive]);
    }
    public function findByBuilding(string $building): array{
        return $this->findManyBy(['location.building' => $building]);
    }
    private function toEntity($doc): PointOfSale{
        return new PointOfSale((string)$doc['_id'], $doc['name'], $doc['is_active'], DateTimeImmutable::createFromMutable($doc['opened_at']->toDateTime()), $doc['max_capacity'], $this->locationToEntity($doc['location']));
    }
    private function locationToEntity($doc): Location{
        return new Location($doc['building'], $doc['floor'], $doc['zone']);
    }
    private function toDocument(PointOfSale $p): array{
        return ['name' => $p->getName(),
            'is_active' => $p->getIsActive(),
            'opened_at' => new UTCDateTime($p->getOpenedAt()),
            'max_capacity' => $p->getMaxCapacity(),
            'location' => $this->locationToDocument($p->getLocation())];
    }
    private function locationToDocument(Location $location): array{
        return ['building' => $location->getBuilding(),
            'floor' => $location->getFloor(),
            'zone' => $location->getZone()];
    }
    private function findOneBy(array $filter): ?PointOfSale{
        $raw_document = $this->collection->findOne($filter);
        if ($raw_document) {
            return $this->toEntity($raw_document);
        }
        return null;
    }
    private function findManyBy(array $filter): array{
        $cursor = $this->collection->find($filter);
        $points = [];
        foreach ($cursor as $point) {
            $points[] = $this->toEntity($point);
        }
        return $points;
    }
}
