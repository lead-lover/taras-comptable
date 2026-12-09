<?php
class Pricing{
    private float $base_price;
    private float $discount_rate;
    public function __construct(float $base_price, float $discount_rate){
        $this->base_price = $base_price;
        $this->discount_rate = $discount_rate;
    }
    public function getBasePrice(): float{
        return $this->base_price;
    }
    public function getDiscountRate(): float{
        return $this->discount_rate;
    }
}