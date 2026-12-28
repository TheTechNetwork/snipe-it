<?php

namespace Tests\Unit\Models;

use App\Models\CheckoutAcceptance;

use function Livewire\invade;

function pngOfSize(int $width, int $height): string
{
    ob_start();
    imagepng(imagecreatetruecolor($width, $height));

    return base64_encode(ob_get_clean());
}

test('acceptance pdf images get an explicit size', function (string $image, string $size) {
    expect(invade(new CheckoutAcceptance)->pdfImageTag($image))->toBe('<img src="@'.$image.'" '.$size.'>');
})->with([
    'one pixel is one point' => fn () => [pngOfSize(300, 60), 'width="400" height="80"'],
    'wide images shrink to the page' => fn () => [pngOfSize(1436, 200), 'width="718" height="100"'],
    'svg with a size' => fn () => [base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="150px" height="30px"/>'), 'width="200" height="40"'],
    'svg with only a view box' => fn () => [base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 90 60"/>'), 'width="120" height="80"'],
    'unreadable image' => fn () => [base64_encode('nonsense'), 'width="133" height="133"'],
]);
