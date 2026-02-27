<?php

namespace Anncsu\Client\Entity;

class Street
{
    public function __construct(
        public readonly int $id,
        public readonly string $istat_code,
        public readonly string $municipality,
        public readonly ?int $national_id,
        public readonly string $street_type,
        public readonly string $name,
        public readonly string $full_street_name,
        public readonly ?string $locality = null
    ) {
    }
}
