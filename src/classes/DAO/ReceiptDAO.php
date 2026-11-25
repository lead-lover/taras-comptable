<?php
use MongoDB\BSON\ObjectId;
use MongoDB\Collection;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Driver\Exception\Exception as MongoException;

class ReceiptDAO
{
    private Collection $collection;

    public function __construct(MongoDB\Database $db)
    {
        $this->collection = $db->selectCollection('Sales');
    }

    // --- CRUD ---
    public function findById(string $id): ?Sale
    {
        return $this->findOneBy(['_id' => new ObjectId($id)]);
    }

    public function findAll(): array
    {
        $receipts = [];
        $cursor = $this->collection->find();
        foreach ($cursor as $receipt) {
            $receipts[] = $this->toEntity($receipt);
        }
        return $receipts;
    }

    public function insert(Sale $receipt): ?string
    {
        try {
            $result = $this->collection->insertOne($this->toDocument($receipt));
        } catch (MongoException $e) {
            return null;
        }
        return (string)$result->getInsertedId();
    }

    public function update(Sale $receipt): bool
    {
        if ($receipt->getId() !== null) {
            $new_sale = $this->toDocument($receipt);
            try {
                $result = $this->collection->replaceOne(['_id' => new ObjectId($receipt->getId())],
                    [$new_sale]);
            } catch (MongoException $e) {
                return false;
            }
            if ($result->getMatchedCount() == 0 || $result->getModifiedCount() == 1) {
                return false;
            }
            return true;
        }
        return false;
    }

    public function delete(string $id): bool
    {
        $result = $this->collection->deleteOne(['_id' => new ObjectId($id)]);
        if ($result->getDeletedCount() == 1) {
            return true;
        }
        return false;
    }


    public function findByReceiptNumber(string $number): ?Sale
    {
        return $this->findOneBy(['receiptNumber' => $number]);
    }

    public function findByPoint(string $pointId): array
    {
        return $this->findManyBy(['point.point_id' => $pointId]);
    }

    public function findOnline(bool $isOnline): array{
        return $this->findManyBy(['is_online' => $isOnline]);

    }
    public function findBetweenDates(DateTimeInterface $from, DateTimeInterface $to): array
    {
        return $this->findManyBy(['created_at' => ['$gte' => new UTCDateTime($from), '$lte' => new UTCDateTime($to)]]);
    }


    private function toEntity($doc): Sale
    {
        $items = [];
        foreach ($doc['items'] as $item) {
            $items[] = $this->itemToEntity($item);
        }
        return new Sale((string)$doc['_id'], $doc['receipt_number'], $doc['is_online'], DateTimeImmutable::createFromMutable($doc['created_at']->toDateTime()), $doc['total_amount_cents'], $items, $this->pointToEntity($doc['point']));
    }

    private function pointToEntity($doc): Point
    {
        return new Point($doc['point_id'], $doc['name']);
    }

    private function itemToEntity($doc): Item
    {
        return new Item($doc['item_id'], $doc['label'], $doc['quantity'], $doc['unit_price_cents'], $this->taxToEntity($doc['tax_details']));
    }

    private function taxToEntity($doc): TaxDetails
    {
        $applied_rates = [];
        foreach ($doc['applied_rates'] as $rate) {
            $applied_rates[] = $this->rateToEntity($rate);
        }
        return new TaxDetails($doc['is_tax_exempt'], $applied_rates);
    }

    private function rateToEntity($doc): AppliedRate
    {
        return new AppliedRate($doc['tax_code'], $doc['percentage']);
    }


    private function toDocument(Sale $r): array
    {
        $items = [];
        foreach ($r->getAllItems() as $item) {
            $items[] = $this->itemToDocument($item);
        }
        $result = [
            'receipt_number' => $r->getReceiptNumber(),
            'is_online' => $r->getIsOnline(),
            'created_at' => new UTCDateTime($r->getCreationDate()),
            'total_amount_cents' => $r->getTotalAmountCents(),
            'point' => $this->pointToDocument($r->getPoint()),
            'items' => $items
        ];
        return $result;
    }

    private function pointToDocument(Point $point): array
    {
        return [
            'point_id' => $point->getId(),
            'name' => $point->getName()
        ];
    }

    private function itemToDocument(Item $item): array
    {
        return [
            'item_id' => $item->getId(),
            'label' => $item->getLabel(),
            'quantity' => $item->getQuantity(),
            'unit_price_cents' => $item->getUnitPriceCents(),
            'tax_details' => $this->taxToDocument($item->getTaxDetails()),
        ];
    }

    private function taxToDocument(TaxDetails $tax): array
    {
        $applied_rates = [];
        foreach ($tax->getAppliedRates() as $rate) {
            $applied_rates[] = $this->rateToDocument($rate);
        }
        return [
            'is_tax_exempt' => $tax->getIs_tax_exempt(),
            'applied_rates' => $applied_rates
        ];
    }

    private function rateToDocument(AppliedRate $rate): array
    {
        return [
            'tax_code' => $rate->getTaxCode(),
            'percentage' => $rate->getPercentage(),
        ];
    }

    private function findOneBy(array $filter): ?Sale{
        $raw_document = $this->collection->findOne($filter);
        if ($raw_document) {
            return $this->toEntity($raw_document);
        }
        return null;
    }

    private function findManyBy(array $filter): array{
        $cursor = $this->collection->find($filter);
        $receipts = [];
        foreach ($cursor as $receipt) {
            $receipts[] = $this->toEntity($receipt);
        }
        return $receipts;
    }
}