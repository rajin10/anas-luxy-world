<?php

use App\Models\Blog;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Support\Facades\DB;

it('full DatabaseSeeder populates a coherent storefront', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Setting::where('name', 'logo')->value('value'))->toBe('uliabazar-logo.png');
    expect(Product::count())->toBe(5);
    expect(Category::count())->toBe(5);
    expect(Blog::count())->toBe(5);
    expect(Order::count())->toBe(0);
    expect(User::count())->toBeGreaterThan(0);
    expect(DB::table('category_product')->count())->toBeGreaterThan(0);
});

it('DemoDataSeeder skips demo data in production', function () {
    app()['env'] = 'production';

    $this->seed(DemoDataSeeder::class);

    expect(Product::count())->toBe(0);

    app()['env'] = 'testing';
});
