<?php

namespace Pallari\ItalianAddress\Entity;

readonly class Street
{
    public function __construct(
        public int $id,
        public string $istat_code,
        public string $municipality,
        public ?int $national_id,
        public string $street_type,
        public string $name,
        public string $full_street_name,
        public ?string $locality = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            istat_code: $data['istat_code'] ?? '',
            municipality: $data['municipality'] ?? '',
            national_id: $data['national_id'] ?? null,
            street_type: $data['street_type'] ?? '',
            name: $data['name'] ?? '',
            full_street_name: $data['full_street_name'] ?? '',
            locality: $data['locality'] ?? null
        );
    }
}
