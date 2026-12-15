<?php
class AccessEvent{
    private ?string $id = null;
    private string $sourceType;
    private string $device_id;
    private string $point_id;
    private DateTimeImmutable $scanned_at;
    private bool $is_valid_entry;
    private Metrics $metrics;
    public function __construct(?string $id, string $sourceType, string $device_id, string $point_id, DateTimeImmutable $scanned_at, bool $is_valid_entry, Metrics $metrics){
        $this->id = $id;
        $this->sourceType = $sourceType;
        $this->device_id = $device_id;
        $this->point_id = $point_id;
        $this->scanned_at = $scanned_at;
        $this->is_valid_entry = $is_valid_entry;
        $this->metrics = $metrics;
    }
    public function getId() : ?string{
        return $this->id;
    }
    public function getSourceType() : string{
        return $this->sourceType;
    }
    public function getDeviceId() : string{
        return $this->device_id;
    }
    public function getPointId() : string{
        return $this->point_id;
    }
    public function getScannedAt() : DateTimeImmutable{
        return $this->scanned_at;
    }
    public function isValidEntry() : bool{
        return $this->is_valid_entry;
    }
    public function getMetrics() : Metrics{
        return $this->metrics;
    }
}