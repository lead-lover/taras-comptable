<?php
class Item{
    private string $id;
    private string $label;
    private int $quantity;
    private int $unitPriceCents;
    private TaxDetails $taxDetails;
    public function __construct(string $id, string $label, int $quantity, int $unitPriceCents, TaxDetails $taxDetails){
        $this->id = $id;
        $this->label = $label;
        $this->quantity = $quantity;
        $this->unitPriceCents = $unitPriceCents;
        $this->taxDetails = $taxDetails;
    }
    public function getId() : string {
        return $this->id;
    }
    public function getLabel() : string {
        return $this->label;
    }
    public function getQuantity(): float {
        return $this->quantity;
    }
    public function getUnitPriceCents() : float {
        return $this->unitPriceCents;
    }
    public function getTaxDetails() : TaxDetails{
        return $this->taxDetails;
    }
}

