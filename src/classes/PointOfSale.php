<?php
class PointOfSale{
    private ?string $_id = null;
    private string $name;
    private bool $is_active;
    private DateTimeImmutable $opened_at;
    private int $max_capacity;
    private Location $location;
    public function __construct(?string $_id, string $name, bool $is_active, DateTimeImmutable $opened_at, int $max_capacity, Location $location){
        $this->_id = $_id;
        $this->name = $name;
        $this->is_active = $is_active;
        $this->opened_at = $opened_at;
        $this->max_capacity = $max_capacity;
        $this->location = $location;
    }
    public function getId(): ?string{
        return $this->_id;
    }
    public function getName() : string{
        return $this->name;
    }
    public function getIsActive() : bool{
        return $this->is_active;
    }
    public function getOpenedAt() : DateTimeImmutable{
        return $this->opened_at;
    }
    public function getMaxCapacity() : int{
        return $this->max_capacity;
    }
    public function getLocation() : Location{
        return $this->location;
    }
}
