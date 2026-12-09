<?php
class Department {
    private string $name;
    private int $revenue;
    private TrafficBreakdown $trafficBreakdown;
    public function __construct(string $name, int $revenue, TrafficBreakdown $trafficBreakdown) {
        $this->name = $name;
        $this->revenue = $revenue;
        $this->trafficBreakdown = $trafficBreakdown;
    }
    public function getName(): string {
        return $this->name;
    }
    public function getRevenue(): int {
        return $this->revenue;
    }
    public function getTrafficBreakdown(): TrafficBreakdown{
        return $this->trafficBreakdown;
    }
}