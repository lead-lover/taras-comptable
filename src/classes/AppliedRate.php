<?php
class AppliedRate{
    private string $taxCode;
    private float $percentage;
    public function __construct(string $taxCode,float $percentage){
        $this->taxCode = $taxCode;
        $this->percentage = $percentage;
    }
    public function getPercentage() : float{
        return $this->percentage;
    }
    public function getTaxCode() : string{
        return $this->taxCode;
    }
}
