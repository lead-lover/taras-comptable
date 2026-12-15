<?php
use MongoDB\BSON\ObjectId;
use MongoDB\Collection;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Driver\Exception\Exception as MongoException;
class CatalogItemsDAO{
    private Collection $collection;
    public function __construct(MongoDB\Database $db){
        $this->collection = $db->selectCollection('Catalog_items');
    }
    public function findAll(){
        return $this->findManyBy([]);
    }
    public function findByID(string $id){
        return $this->findOneBy(['_id' => new ObjectId($id)]);
    }
    public function create(Catalog_Items $catalog){
        try{
        $result = $this->collection->insertOne($this->catalogItemsToDocument($catalog));
        }catch(MongoException $e){
            return null;
        }
        return (string)$result->getInsertedId();
    }
    public function update(Catalog_Items $catalog){
        if($catalog->getId() !== null){
            try{
                $result = $this->collection->replaceOne(['_id' => new ObjectId($catalog->getId())], $this->catalogItemsToDocument($catalog));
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
    public function delete(string $id){
        $result = $this->collection->deleteOne(['_id' => new ObjectId($id)]);
        if ($result->getDeletedCount() == 1) {
            return true;
        }
        return false;
    }

    private function catalogItemsToEntity($document){
            return new Catalog_Items((string)$document['_id'], $document['title'], $document['is_available'],DateTimeImmutable::createFromMutable($document['updated_at']->toDateTime()), $document['tags']->getArrayCopy(),$this->pricingToEntity($document['pricing'])  );
    }
    private function pricingToEntity($doc): Pricing{
            return new Pricing($doc['base_price'] , $doc['discount_rate']);
    }
    private function catalogItemsToDocument(Catalog_Items $entity){
        return [
            'title' => $entity->getTitle(),
            'is_available' => $entity->isAvailable(),
            'updated_at' => new UTCDateTime($entity->getUpdatedAt()),
            'tags' => $entity->getTags(),
            'pricing' => $this->pricingToDocument($entity->getPricing()),
        ];
    }
    private function pricingToDocument(Pricing $entity){
        return [
          'base_price' => $entity->getBasePrice(),
          'discount_rate'  => $entity->getDiscountRate(),
        ];
    }
    private function findOneBy(array $filter): ?Catalog_Items{
        $raw_document = $this->collection->findOne($filter);
        if ($raw_document) {
            return $this->catalogItemsToEntity($raw_document);
        }
        return null;
    }

    private function findManyBy(array $filter): array{
        $cursor = $this->collection->find($filter);
        $items = [];
        foreach ($cursor as $item) {
            $items[] = $this->catalogItemsToEntity($item);
        }
        return $items;
    }


}