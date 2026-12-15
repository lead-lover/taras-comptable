<?php
class Recent_reward{
    private string $reward_name;
    private DateTimeImmutable $claimed_at;
    public function __construct(string $reward_name, DateTimeImmutable $claimed_at){
        $this->reward_name = $reward_name;
        $this->claimed_at = $claimed_at;
    }
    public function getRewardName(): string{
        return $this->reward_name;
    }
    public function getClaimedAt(): DateTimeImmutable{
        return $this->claimed_at;
    }
}
