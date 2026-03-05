<?php

namespace Pallari\ItalianAddress\Entity;

readonly class Address
{
    public function __construct(
        public int $id,
        public int $street_id,
        public string $number,
        public ?string $suffix,
        public string $full_number,
        public ?string $specificity,
        public ?float $latitude = null,
        public ?float $longitude = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            street_id: (int) $data['street_id'],
            number: (string) $data['number'],
            suffix: $data['suffix'] ?? null,
            full_number: $data['full_number'] ?? '',
            specificity: $data['specificity'] ?? null,
            latitude: isset($data['latitude']) ? (float) $data['latitude'] : null,
            longitude: isset($data['longitude']) ? (float) $data['longitude'] : null
        );
    }
}
