<?php
class Location{
    private string $building;
    private int $floor;
    private string $zone;
    public function __construct(string $building, int $floor, string $zone){
        $this->building = $building;
        $this->floor = $floor;
        $this->zone = $zone;
    }
    public function getBuilding() : string{
        return $this->building;
    }
    public function getFloor() : int{
        return $this->floor;
    }
    public function getZone() : string{
        return $this->zone;
    }
}
