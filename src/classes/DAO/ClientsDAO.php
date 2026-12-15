<?php
use MongoDB\BSON\ObjectId;
use MongoDB\Collection;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Driver\Exception\Exception as MongoException;
class ClientsDAO{
    private Collection $collection;
    public function __construct(MongoDB\Database $db){
        $this->collection = $db->selectCollection('Clients');
    }
    public function create(Client $client){
        try{
        $result = $this->collection->insertOne($this->clientToDocument($client));
        }catch(MongoException $e){
            return null;
        }
        return (string)$result->getInsertedId();
    }
    public function update(Client $client){
        if($client->getId() !== null){
            try {
                $result = $this->collection->replaceOne(['_id' => new ObjectId($client->getId())], $this->clientToDocument($client));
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
    public function findAll(){
        return $this->findManyBy([]);
    }
    public function findById($id){
        return $this->findOneBy(['_id' => new ObjectId($id)]);
    }
    private function clientToEntity($document){
        return new Client((string)$document['_id'], $document['first_name'], $document['last_name'], DateTimeImmutable::createFromMutable($document['birth_date']->toDateTime()), $document['is_vip'], $document['total_spent'], $this->loyaltyCardToEntity($document['loyalty_card']) );
    }
    private function loyaltyCardToEntity($document){
        $recentRewards = [];
        foreach ($document['recent_rewards'] as $reward){
            $recentRewards[] = $this->recentRewardToEntity($reward);
        }
        return new Loyalty_card($document['card_number'], $document['points_balance'], $recentRewards);
    }
    private function recentRewardToEntity($document){
        return new Recent_reward($document['reward_name'], DateTimeImmutable::createFromMutable($document['claimed_at']->toDateTime()));
    }
    private function clientToDocument(Client $client){
        return [
            'first_name' => $client->getFirstName(),
            'last_name' => $client->getLastName(),
            'birth_date' => new UTCDateTime($client->getBirthDate()),
            'is_vip' => $client->getIsVip(),
            'total_spent' => $client->getTotalSpent(),
            'loyalty_card' => $this->loyaltyCardToDocument($client->getLoyaltyCard()),
        ];
    }
    private function loyaltyCardToDocument(Loyalty_card $card){
        $recentRewards = [];
        foreach ($card->getRecentRewards() as $reward){
            $recentRewards[] = $this->recentRewardToDocument($reward);
        }
        return [
            'card_number' => $card->getCardNumber(),
            'points_balance' => $card->getPointsBalance(),
            'recent_rewards' => $recentRewards
        ];
    }
    private function recentRewardToDocument(Recent_reward $reward){
        return [
            'reward_name' => $reward->getRewardName(),
            'claimed_at' => new UTCDateTime($reward->getClaimedAt())
        ];
    }
    private function findOneBy(array $filter): ?Client{
        $raw_document = $this->collection->findOne($filter);
        if ($raw_document) {
            return $this->clientToEntity($raw_document);
        }
        return null;
    }

    private function findManyBy(array $filter): array{
        $cursor = $this->collection->find($filter);
        $clients = [];
        foreach ($cursor as $client) {
            $clients[] = $this->clientToEntity($client);
        }
        return $clients;
    }
}