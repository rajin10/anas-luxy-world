<?php

use App\Models\Slider;
use Database\Seeders\AdminSeeder;
use Database\Seeders\CatalogSeeder;
use Database\Seeders\ContentSeeder;
use Database\Seeders\RoleSeeder;

beforeEach(function () {
    $this->seed(RoleSeeder::class);
    $this->seed(AdminSeeder::class);
    $this->seed(CatalogSeeder::class);
});

it('seeds the Ulia Bazar homepage banner', function () {
    $this->seed(ContentSeeder::class);

    expect(Slider::where('status', true)->count())->toBeGreaterThanOrEqual(1);
    expect(Slider::where('image', 'uliabazar-home-banner.jpg')->value('status'))->toBeTruthy();
});

it('ContentSeeder is idempotent', function () {
    $this->seed(ContentSeeder::class);
    $this->seed(ContentSeeder::class);

    expect(Slider::where('image', 'uliabazar-home-banner.jpg')->count())->toBe(1);
});
