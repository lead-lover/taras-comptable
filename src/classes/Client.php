<?php
class Client {
    private ?string $_id;
    private string $first_name;
    private string $last_name;
    private DateTimeImmutable $дата_народження;
    private bool $is_vip;
    private float $total_spent;
    private Loyalty_card $loyaltyCard;
    public function __construct(?string $_id , string $first_name , string $last_name , DateTimeImmutable $birth_date , bool $is_vip , float $total_spent , Loyalty_card $loyaltyCard){
        $this->_id = $_id;
        $this->first_name = $first_name;
        $this->last_name = $last_name;
        $this->дата_народження = $birth_date;
        $this->is_vip = $is_vip;
        $this->total_spent = $total_spent;
        $this->loyaltyCard = $loyaltyCard;
    }
    public function getId() : ?string{
        return $this->_id;
    }
    public function getFirstName() : string{
        return $this->first_name;
    }
    public function getLastName() : string{
        return $this->last_name;
    }
    public function getBirthDate() : DateTimeImmutable{
        return $this->дата_народження;
    }
    public function getIsVip() : bool{
        return $this->is_vip;
    }
    public function getTotalSpent(): float{
        return $this->total_spent;
    }
    public function getLoyaltyCard() : Loyalty_card{
        return $this->loyaltyCard;
    }
}
