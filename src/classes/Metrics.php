<?php
class Metrics{
    private ?string $ticket_type;
    private ?bool $is_a_child;
    private ?float $confidence_score;
    public function __construct(?string $ticket_type, ?bool $is_a_child, ?float $confidence_score){
        $this->ticket_type = $ticket_type;
        $this->is_a_child = $is_a_child;
        $this->confidence_score = $confidence_score;
    }
    public function getTicketType() : ?string{
        return $this->ticket_type;
    }
    public function getIsChild() : ?bool{
        return $this->is_a_child;
    }
    public function getConfidenceScore() : ?float{
        return $this->confidence_score;
    }
}