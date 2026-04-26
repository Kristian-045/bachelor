<?php

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

use Database\Factories\ReservationFactory;
use Database\Seeders\PermissionSeeder;
use Tests\Traits\HasPermissionHelpers;
use Tests\Traits\HasServiceAuthorization;

pest()->extend(Tests\TestCase::class)
    ->use(
        Illuminate\Foundation\Testing\RefreshDatabase::class,
        HasPermissionHelpers::class,
        HasServiceAuthorization::class
    )
    ->beforeEach(function () {
        ReservationFactory::resetState();
        $this->seed(PermissionSeeder::class);
    })
    ->in('Feature', 'Browser');

pest()
    ->group('browser')
    ->in('Browser');

// add to group livewire so i can exclude livewire tests
pest()
    ->beforeEach(function () {})->group('livewire')
    ->in('Feature/Livewire');
/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

require_once __DIR__.'/Helpers/DefaultData.php';
require_once __DIR__.'/Helpers/Helper.php';
require_once __DIR__.'/Helpers/PolicyExpectations.php';
