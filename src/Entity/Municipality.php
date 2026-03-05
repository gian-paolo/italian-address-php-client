<?php

namespace Pallari\ItalianAddress\Entity;

readonly class Municipality
{
    public function __construct(
        public string $istat_code,
        public string $name,
        public string $province,
        public string $region,
        public ?string $cadastral_code = null
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            istat_code: $data['istat_code'] ?? '',
            name: $data['name'] ?? '',
            province: $data['province'] ?? '',
            region: $data['region'] ?? '',
            cadastral_code: $data['cadastral_code'] ?? null
        );
    }
}
