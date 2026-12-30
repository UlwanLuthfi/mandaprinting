<?php

namespace App\Services;

use App\Enums\PriceType;
use InvalidArgumentException;

class PriceCalculator
{
    public function convertCmToMeters(float $centimeters): float
    {
        return $centimeters / 100;
    }

    /**
     * @return array{
     *     total: int,
     *     length_m: float|null,
     *     width_m: float|null,
     *     area_m2: float|null,
     *     breakdown: string
     * }
     */
    public function calculate(
        int|float $tariff,
        int $quantity,
        int|float|string|null $lengthCm = null,
        int|float|string|null $widthCm = null,
        PriceType|string $pricingType = PriceType::Area,
        string $unit = 'per m²',
    ): array {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Jumlah minimal 1.');
        }

        if ($tariff < 0) {
            throw new InvalidArgumentException('Tarif tidak boleh bernilai negatif.');
        }

        $isArea = $pricingType instanceof PriceType
            ? $pricingType->isArea()
            : in_array($pricingType, ['area', 'luas'], true);

        if ($isArea) {
            if ($lengthCm === null) {
                throw new InvalidArgumentException('Panjang harus lebih dari 0 cm.');
            }

            if (! is_numeric($lengthCm)) {
                throw new InvalidArgumentException('Masukan panjang harus berupa angka.');
            }

            $lengthValue = (float) $lengthCm;

            if ($lengthValue <= 0) {
                throw new InvalidArgumentException('Panjang harus lebih dari 0 cm.');
            }

            if ($widthCm === null) {
                throw new InvalidArgumentException('Lebar harus lebih dari 0 cm.');
            }

            if (! is_numeric($widthCm)) {
                throw new InvalidArgumentException('Masukan lebar harus berupa angka.');
            }

            $widthValue = (float) $widthCm;

            if ($widthValue <= 0) {
                throw new InvalidArgumentException('Lebar harus lebih dari 0 cm.');
            }

            $lengthM = $this->convertCmToMeters($lengthValue);
            $widthM = $this->convertCmToMeters($widthValue);
            $areaM2 = $lengthM * $widthM;
            $total = (int) round($areaM2 * $tariff * $quantity);

            $breakdown = sprintf(
                '%s m × %s m × %s × %d pcs',
                $this->formatDecimal($lengthM),
                $this->formatDecimal($widthM),
                $this->formatRupiah($tariff),
                $quantity,
            );

            return [
                'total' => $total,
                'length_m' => $lengthM,
                'width_m' => $widthM,
                'area_m2' => $areaM2,
                'breakdown' => $breakdown,
            ];
        }

        $total = (int) round($tariff * $quantity);
        $unitLabel = str_replace('per ', '', $unit);

        return [
            'total' => $total,
            'length_m' => null,
            'width_m' => null,
            'area_m2' => null,
            'breakdown' => sprintf(
                '%s × %d %s',
                $this->formatRupiah($tariff),
                $quantity,
                $unitLabel,
            ),
        ];
    }

    public function formatRupiah(int|float $amount): string
    {
        return 'Rp '.number_format((int) round($amount), 0, ',', '.');
    }

    public function formatDecimal(float $value): string
    {
        $formatted = number_format($value, 2, ',', '.');

        return rtrim(rtrim($formatted, '0'), ',');
    }
}
