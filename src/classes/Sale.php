<?php
class Sale{
    private ?string $_id = null;
    private string $receiptNumber;
    private bool $is_online;
    private DateTimeImmutable $created_at;
    private int $total_amount_cents;
    private array $items ;
    private Point $point;
    public function __construct(?string $_id,string $receiptNumber, bool $is_online , DateTimeImmutable $created_at , int $total_amount_cents, array $items, Point $point){
        $this->_id = $_id;
        $this->receiptNumber = $receiptNumber;
        $this->is_online = $is_online;
        $this->created_at = $created_at;
        $this->total_amount_cents = $total_amount_cents;
        $this->items = $items;
        $this->point = $point;
    }
    public function getId(): ?string{
        return $this->_id;
    }
    public function getAllItems() : array{
        return $this->items;
    }
    public function getTotalAmountCents() : string {
        return $this->total_amount_cents;
    }
    public function getReceiptNumber() : string{
        return $this->receiptNumber;
    }
    public function getIsOnline(): bool{
        return $this->is_online;
    }
    public function getCreationDate() : DateTimeImmutable{
        return $this->created_at;
    }
    public function getPoint() : Point{
        return $this->point;
    }
}