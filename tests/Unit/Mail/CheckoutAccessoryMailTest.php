<?php

namespace Tests\Unit\Mail;

use App\Mail\CheckoutAccessoryMail;
use App\Models\Accessory;
use App\Models\Asset;
use App\Models\Location;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

test('shows location of checkout target', function (Model $target, string $expectedLocationName) {
    $lightsaber = Accessory::factory()
        ->forLocation(['name' => 'Jedi Temple'])
        ->create();

    $mail = new CheckoutAccessoryMail($lightsaber, $target, User::factory()->create(), null, null);

    $mail->assertSeeInOrderInText([trans('general.location'), $expectedLocationName]);
    $mail->assertDontSeeInText('Jedi Temple');
})->with([
    'User' => [
        fn () => [
            'target' => User::factory()
                ->forLocation(['name' => 'Tatooine'])
                ->create(),
            'expectedLocationName' => 'Tatooine',
        ],
    ],

    'Asset' => [
        fn () => [
            'target' => Asset::factory()
                ->forLocation(['name' => 'Hoth'])
                ->create(),
            'expectedLocationName' => 'Hoth',
        ],
    ],

    'Location' => [
        function () {
            $leia = User::factory()->create();

            return [
                'target' => Location::factory()->create(['name' => 'Echo Base', 'manager_id' => $leia->id]),
                'expectedLocationName' => 'Echo Base',
            ];
        },
    ],
]);

test('does not show location when user has no location', function () {
    $han = User::factory()->create(['location_id' => null]);
    $lightsaber = Accessory::factory()
        ->forLocation(['name' => 'Jedi Temple'])
        ->create();

    $mail = new CheckoutAccessoryMail($lightsaber, $han, User::factory()->create(), null, null);

    $mail->assertDontSeeInText(trans('general.location'));
});
