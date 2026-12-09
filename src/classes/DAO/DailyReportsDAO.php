<?php
use MongoDB\BSON\ObjectId;
use MongoDB\Collection;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Driver\Exception\Exception as MongoException;

class DailyReportsDAO{
    private Collection $collection;

    public function __construct(MongoDB\Database $db){
        $this->collection = $db->selectCollection('DailyComptableReports');
    }
    public function findById(string $id) : ?DailyReport{
        return $this->findOneBy(['_id' => new ObjectId($id)]);
    }
    public function findByDate(string $date) : ?DailyReport{
        $day = (new DateTimeImmutable($date))->setTime(0, 0);
        return $this->findOneBy(['report_date' => ['$gte' => new UTCDateTime($day), '$lt' => new UTCDateTime($day->modify('+1 day'))]]);
    }
    public function findAll(): array{
        $reports= [];
        $cursor = $this->collection->find();
        foreach($cursor as $report){
            $reports[] = $this->toEntity($report);
        }
    return $reports;
    }
    public function update(DailyReport $report): bool{
        $newReport = $this->toDocument($report);
        try {
            $result = $this->collection->ReplaceOne(['_id' => new ObjectId($report->getId())], $newReport);
        }catch(MongoException $e){
            return false;
        }
        if($result->getMatchedCount()!=1){
            return false;
        }
        return true;
    }
    public function insert(DailyReport $report): ?string{
        $newReport = $this->toDocument($report);
        try{
            $result = $this->collection->InsertOne($newReport);
        }catch(MongoException $e){
            return null;
        }
        return (string)$result->getInsertedId();
    }
    public function delete(string $id): bool{
        try{
            $result = $this->collection->DeleteOne(['_id' => new ObjectId($id)]);
        }catch(MongoException $e){
            return false;
        }
        if($result->getDeletedCount()!=1){
            return false;
        }
        return true;
    }
    private function toEntity($doc): DailyReport
    {
        $departments = [];
        foreach ($doc['departments'] as $department) {
            $departments[] = $this->departmentToEntity($department);
        }
        return new DailyReport((string)$doc['_id'], DateTimeImmutable::createFromMutable($doc['report_date']->toDateTime()), $doc['is_validated'], $doc['generated_by'] , $doc['global_revenue'], $departments);
    }
    private function departmentToEntity($doc): Department{
        return new Department($doc['department_name'], $doc['revenue'], $this->trafficBreakdownToEntity($doc['traffic_breakdown']));
    }
    private function trafficBreakdownToEntity($doc): TrafficBreakdown
    {
        $turnstiles_stats = [];
        foreach ($doc['turnstile_stats'] as $turnstile) {
            $turnstiles_stats[] = $this->turnstileToEntity($turnstile);
        }
        return new TrafficBreakdown($doc['camera_child_count'], $turnstiles_stats);
    }

    private function turnstileToEntity($doc): Turnstile
    {
        return new Turnstile($doc['ticket_type'], $doc['entries_count']);
    }


    private function toDocument(DailyReport $dR): array
    {
        $departments = [];
        foreach ($dR->getDepartements() as $dept) {
            $departments[] = $this->departmentToDocument($dept);
        }
        $result = [
            'report_date' =>new UTCDateTime($dR->getReportDate()),
            'is_validated' => $dR->isValidated(),
            'generated_by' => $dR->getGeneratedBy(),
            'global_revenue' => $dR->getGlobalRevenue(),
            'departments' => $departments,
        ];
        return $result;
    }
    private function departmentToDocument(Department $dept): array
    {
        return [
            'department_name' => $dept->getName(),
            'revenue' => $dept->getRevenue(),
            'traffic_breakdown' => $this->trafficBreakdownToDocument($dept->getTrafficBreakdown()),
        ];
    }

    private function trafficBreakdownToDocument(TrafficBreakdown $tb): array
    {
        $turnstiles_stats = [];
        foreach ($tb->getTurnstileStats() as $tS) {
            $turnstiles_stats[] = $this->turnstileToDocument($tS);
        }
        return [
            'camera_child_count' => $tb->getCameraChildsCount(),
            'turnstile_stats' => $turnstiles_stats,
        ];
    }

    private function turnstileToDocument(Turnstile $t): array
    {
        return [
            'ticket_type' => $t->getTicketType(),
            'entries_count' => $t->getEntriesCount(),
        ];
    }

    private function findOneBy(array $filter): ?DailyReport{
        $raw_document = $this->collection->findOne($filter);
        if ($raw_document) {
            return $this->toEntity($raw_document);
        }
        return null;
    }

    private function findManyBy(array $filter): array{
        $cursor = $this->collection->find($filter);
        $dailyReports = [];
        foreach ($cursor as $receipt) {
            $dailyReports[] = $this->toEntity($receipt);
        }
        return $dailyReports;
    }
}