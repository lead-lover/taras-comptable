<?php
class DailyReport {
    private ?string $id ;
    private DateTimeImmutable $report_date;
    private bool $is_validated;
    private string $generated_by;
    private float $global_revenue;
    private array $departements;
    public function __construct(?string $id , DateTimeImmutable $report_date, bool $is_validated, string $generated_by, float $global_revenue, array $departements) {
        $this->id = $id;
        $this->report_date = $report_date;
        $this->is_validated = $is_validated;
        $this->generated_by = $generated_by;
        $this->global_revenue = $global_revenue;
        $this->departements = $departements;
    }
    public function getId(): ?string {
        return $this->id;
    }
    public function getReportDate(): DateTimeImmutable {
        return $this->report_date;
    }
    public function isValidated(): bool {
        return $this->is_validated;
    }
    public function getGeneratedBy(): string {
        return $this->generated_by;
    }
    public function getGlobalRevenue(): float {
        return $this->global_revenue;
    }
    public function getDepartements(): array {
        return $this->departements;
    }
}
