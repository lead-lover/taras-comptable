<?php
class Turnstile{
    private string $ticket_type;
    private int $entries_count;
    public function __construct(string $ticket_type, int $entries_count){
        $this->ticket_type = $ticket_type;
        $this->entries_count = $entries_count;
    }
    public function getTicketType() : string{
        return $this->ticket_type;
    }
    public function getEntriesCount() : int{
        return $this->entries_count;
    }
}