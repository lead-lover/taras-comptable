<?php
class TaxDetails{
    private bool $isTaxExempt;
    private array $appliedRates;
    public function __construct(bool $isTaxExempt,array $appliedRates){
        $this->isTaxExempt = $isTaxExempt;
        $this->appliedRates = $appliedRates;
    }
    public function getIs_tax_exempt(): bool{
        return $this->isTaxExempt;
    }
    public function getAppliedRates() : array{
        return $this->appliedRates;
    }
    public function taxToEntity($doc){
        $appliedRates = [];
        foreach($doc['applied_rates'] as $rate){
            $appliedRate = new AppliedRate();

        }
        return new TaxDetails($doc['is_tax_exempt'], $appliedRates);
    }
}
