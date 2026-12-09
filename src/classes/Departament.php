<?php
class Department {
    private string $name;
    private float $revenue;
    private TrafficBreakdown $trafficBreakdown;
    public function __construct(string $name, float $revenue, TrafficBreakdown $trafficBreakdown) {
        $this->name = $name;
        $this->revenue = $revenue;
        $this->trafficBreakdown = $trafficBreakdown;
    }
    public function getName(): string {
        return $this->name;
    }
    public function getRevenue(): float {
        return $this->revenue;
    }
    public function getTrafficBreakdown(): TrafficBreakdown{
        return $this->trafficBreakdown;
    }
}