<?php
use MongoDB\BSON\ObjectId;
use MongoDB\Collection;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Driver\Exception\Exception as MongoException;
class AccessEventsDAO {
    private Collection $collection;
    public function __construct(MongoDB\Database $db) {
        $this->collection = $db->selectCollection('AccessEvent');
    }
    public function getAll(){
        return $this->findManyBy([]);
    }
    public function getById($id){
        return $this->findOneBy(['_id' => new ObjectId($id)]);
    }
    public function create(AccessEvent $accessEvent){
        try{
        $result = $this->collection->InsertOne($this->toDocument($accessEvent));
        }catch(MongoException $e){
            return null;
        }
        return (string)$result->getInsertedId();
    }
    public function update(AccessEvent $accessEvent){
        if($accessEvent->getId() != null){
            try{
                $result = $this->collection->replaceOne(['_id'=> new ObjectId($accessEvent->getId())], $this->toDocument($accessEvent));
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
    public function delete(AccessEvent $accessEvent){
        $result = $this->collection->deleteOne(['_id'=> new ObjectId($accessEvent->getId())]);
        if ($result->getDeletedCount() == 1) {
            return true;
        }
        return false;
    }
    private function toEntity($doc){
        return new AccessEvent((string)$doc['_id'],
            $doc['source_type'],
            $doc['device_id'],
            $doc['point_id'],
            DateTimeImmutable::createFromMutable($doc['scanned_at']->toDateTime()),
            $doc['is_valid_entry'],
            $this->metricsToEntity($doc['metrics'])
        );
    }
    private function metricsToEntity($doc){
        return new Metrics($doc['ticket_type'] ?? null, $doc['is_a_child'] ?? null, $doc['confidence_score'] ?? null);
    }
    private function toDocument(AccessEvent $entity){
        return [
            'source_type'=> $entity->getSourceType(),
            'device_id' =>$entity->getDeviceId(),
            'point_id'=>$entity->getPointId(),
            'scanned_at'=>new UTCDateTime($entity->getScannedAt()),
            'is_valid_entry'=>$entity->isValidEntry(),
            'metrics'=>$this->metricsToDocument($entity->getMetrics())
        ];
    }
    private function metricsToDocument(Metrics $entity){
        return [
            'ticket_type' => $entity->getTicketType(),
            'is_a_child'=>$entity->getIsChild(),
            'confidence_score' => $entity->getConfidenceScore()
        ];
    }

    private function findOneBy(array $filter): ?AccessEvent{
        $raw_document = $this->collection->findOne($filter);
        if ($raw_document) {
            return $this->toEntity($raw_document);
        }
        return null;
    }

    private function findManyBy(array $filter): array{
        $cursor = $this->collection->find($filter);
        $events = [];
        foreach ($cursor as $event) {
            $events[] = $this->toEntity($event);
        }
        return $events;
    }

}
