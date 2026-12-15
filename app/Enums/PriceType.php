<?php

namespace App\Enums;

enum PriceType: string
{
    case Area = 'area';
    case Unit = 'unit';

    public function isArea(): bool
    {
        return $this === self::Area;
    }

    public function label(): string
    {
        return match ($this) {
            self::Area => 'Berbasis Luas (cm × cm ke m²)',
            self::Unit => 'Berbasis Satuan (per lembar / pcs)',
        };
    }
}
