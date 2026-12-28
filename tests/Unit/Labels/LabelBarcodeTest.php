<?php

namespace Tests\Unit\Labels;

use App\Models\Labels\DefaultLabel;
use TCPDF;

/**
 * Collect the rectangles a barcode is drawn with, as [x, y, width, height].
 */
function drawnBars(callable $draw): array
{
    $bars = [];
    $pdf = \Mockery::mock(TCPDF::class);
    $pdf->shouldReceive('Rect')->andReturnUsing(function (...$arguments) use (&$bars) {
        $bars[] = array_slice($arguments, 0, 4);
    });

    $draw(new DefaultLabel, $pdf);

    return $bars;
}

test('a 1d barcode fills its box when the label is measured in inches', function () {
    $bars = drawnBars(fn ($label, $pdf) => $label->write1DBarcode($pdf, '6244440540', 'C128', 0.2, 0.7, 1.9, 0.15));

    expect(count($bars))->toBeGreaterThan(20)
        ->and(min(array_column($bars, 0)))->toEqualWithDelta(0.2, 0.0001)
        ->and(max(array_map(fn ($bar) => $bar[0] + $bar[2], $bars)))->toEqualWithDelta(2.1, 0.0001)
        ->and(array_unique(array_column($bars, 3)))->toHaveCount(1)
        ->and($bars[0][3])->toEqualWithDelta(0.15, 0.0001);
});

test('a 2d barcode stays square and centered in its box', function () {
    $bars = drawnBars(fn ($label, $pdf) => $label->write2DBarcode($pdf, 'https://example.org/hardware/1', 'QRCODE', 1, 1, 0.9, 0.5));

    expect(count($bars))->toBeGreaterThan(20)
        ->and(min(array_column($bars, 0)))->toEqualWithDelta(1.2, 0.0001)
        ->and(max(array_map(fn ($bar) => $bar[0] + $bar[2], $bars)))->toEqualWithDelta(1.7, 0.0001)
        ->and(min(array_column($bars, 1)))->toEqualWithDelta(1, 0.0001)
        ->and(max(array_map(fn ($bar) => $bar[1] + $bar[3], $bars)))->toEqualWithDelta(1.5, 0.0001);
});

test('a value the barcode type cannot hold is skipped', function () {
    $bars = drawnBars(fn ($label, $pdf) => $label->write1DBarcode($pdf, 'not a number', 'EAN13', 0, 0, 2, 1));

    expect($bars)->toBe([]);
});
