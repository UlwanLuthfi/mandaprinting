<?php

use App\Services\PriceCalculator;

test('konversi cm ke meter bekerja akurat', function () {
    $calculator = new PriceCalculator;

    expect($calculator->convertCmToMeters(250))->toBe(2.5);
    expect($calculator->convertCmToMeters(100))->toBe(1.0);
});

test('hitung estimasi harga berbasis luas sesuai skenario UT-01 sampai UT-03', function () {
    $calculator = new PriceCalculator;

    $ut01 = $calculator->calculate(25000, 1, 200, 100, 'luas');
    expect($ut01['total'])->toBe(50000);

    $ut02 = $calculator->calculate(25000, 2, 200, 100, 'luas');
    expect($ut02['total'])->toBe(100000);

    $ut03 = $calculator->calculate(35000, 3, 150, 80, 'luas');
    expect($ut03['area_m2'])->toEqualWithDelta(1.2, 0.0001);
    expect($ut03['total'])->toBe(126000);
});

test('hitung estimasi harga berbasis satuan bekerja akurat', function () {
    $calculator = new PriceCalculator;

    $result = $calculator->calculate(15000, 4, null, null, 'satuan', 'per lembar');
    expect($result['total'])->toBe(60000);
    expect($result['breakdown'])->toBe('Rp 15.000 × 4 lembar');
});

test('menolak panjang nol atau negatif dan jumlah di bawah satu (UT-05, UT-06)', function () {
    $calculator = new PriceCalculator;

    expect(fn () => $calculator->calculate(25000, 1, 0, 100, 'luas'))
        ->toThrow(InvalidArgumentException::class, 'Panjang harus lebih dari 0 cm.');

    expect(fn () => $calculator->calculate(25000, 0, 200, 100, 'luas'))
        ->toThrow(InvalidArgumentException::class, 'Jumlah minimal 1.');

    expect(fn () => $calculator->calculate(25000, -1, 200, 100, 'luas'))
        ->toThrow(InvalidArgumentException::class, 'Jumlah minimal 1.');
});

test('menolak panjang atau lebar non-angka (UT-07)', function () {
    $calculator = new PriceCalculator;

    expect(fn () => $calculator->calculate(25000, 1, 'abc', 100, 'luas'))
        ->toThrow(InvalidArgumentException::class, 'Masukan panjang harus berupa angka.');

    expect(fn () => $calculator->calculate(25000, 1, 200, 'abc', 'luas'))
        ->toThrow(InvalidArgumentException::class, 'Masukan lebar harus berupa angka.');
});
