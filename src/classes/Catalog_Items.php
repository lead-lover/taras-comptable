<?php
class Catalog_Items{
private ?string $id;
private string $title;
private bool $is_available;
private DateTimeImmutable $updated_at;
private array $tags;
private Pricing $pricing;
public function __construct(
    ?string $id,
    string $title,
    bool $is_available,
    DateTimeImmutable $updated_at,
    array $tags,
    Pricing $pricing
)
{
    $this->id = $id;
    $this->title = $title;
    $this->is_available = $is_available;
    $this->updated_at = $updated_at;
    $this->tags = $tags;
    $this->pricing = $pricing;
}
public function getId(): ?string{
    return $this->id;
}
public function getTitle(): string{
    return $this->title;
}
public function isAvailable(): bool{
    return $this->is_available;
}
public function getUpdatedAt(): DateTimeImmutable{
    return $this->updated_at;
}
public function getTags(): array{
    return $this->tags;
}
public function getPricing(): Pricing{
    return $this->pricing;
}

}
