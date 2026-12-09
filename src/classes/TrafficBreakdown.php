<?php
class TrafficBreakdown {
    private int $camera_childs_count;
    private array $stats;
    public function __construct(int $camera_childs_count, array $stats) {
        $this->camera_childs_count = $camera_childs_count;
        $this->stats = $stats;
    }
    public function getCameraChildsCount(): int {
        return $this->camera_childs_count;
    }
    public function getTurnstileStats(): array {
        return $this->stats;
    }
}
