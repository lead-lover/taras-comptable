<?php
class Loyalty_card{
    private string $card_number;
    private int $points_balance;
    private array $recent_rewards;
    public function __construct(string $card_number, int $points_balance, array $recent_rewards){
        $this->card_number = $card_number;
        $this->points_balance = $points_balance;
        $this->recent_rewards = $recent_rewards;
    }
    public function getCardNumber() : string{
        return $this->card_number;
    }
    public function getPointsBalance() : int{
        return $this->points_balance;
    }
    public function getRecentRewards() : array{
        return $this->recent_rewards;
    }
}