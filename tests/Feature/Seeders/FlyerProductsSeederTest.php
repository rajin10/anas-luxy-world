<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\FlyerProductsSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\DB;

it('seeds the seven flyer products with images and is idempotent', function () {
    $this->seed(RoleSeeder::class);
    $vendorRole = Role::where('slug', 'vendor')->firstOrFail();
    User::factory()->create([
        'role_id' => $vendorRole->id,
        'username' => 'local-demo-store',
        'email' => 'local-demo-store@example.test',
        'phone' => '01000000000',
    ]);

    $this->seed(FlyerProductsSeeder::class);
    $this->seed(FlyerProductsSeeder::class);

    $products = Product::whereIn('slug', [
        'khati-modhu-500g',
        'gaowa-ghi-500g',
        'ghani-bhanga-shorishar-tel-1l',
        'khejur-gur-500g',
        'holud-gura-200g',
        'morich-gura-200g',
        'superfood-chia-seed-200g',
    ])->with('images')->get();

    expect($products)->toHaveCount(7)
        ->and($products->pluck('quantity')->unique()->all())->toBe([0])
        ->and($products->sum(fn (Product $product) => $product->images->count()))->toBe(7)
        ->and($products->firstWhere('slug', 'khati-modhu-500g')->regular_price)->toBe('650')
        ->and(Category::where('slug', 'spices')->count())->toBe(1);

    foreach ($products as $product) {
        expect(is_file(public_path('uploads/product/'.$product->image)))->toBeTrue();
        expect(is_file(public_path('uploads/product/'.$product->images->first()->name)))->toBeTrue();
    }

    $variants = DB::table('color_product')
        ->join('colors', 'colors.id', '=', 'color_product.color_id')
        ->whereIn('colors.slug', ['ulia-honey-500g', 'ulia-honey-1kg', 'ulia-ghee-500g', 'ulia-ghee-1kg'])
        ->get();

    expect($variants)->toHaveCount(4)
        ->and($variants->pluck('qnty')->unique()->all())->toBe([0])
        ->and($variants->where('slug', 'ulia-ghee-1kg')->first()->price)->toBe(1800);
});
