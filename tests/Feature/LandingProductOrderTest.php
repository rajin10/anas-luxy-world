<?php

use App\Core\ShoppingCart\Facades\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\FlyerProductsSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->withoutVite();
    $this->seed(RoleSeeder::class);

    $vendorRole = Role::where('slug', 'vendor')->firstOrFail();
    User::factory()->create([
        'role_id' => $vendorRole->id,
        'username' => 'local-demo-store',
        'email' => 'local-demo-store@example.test',
        'phone' => '01000000000',
    ]);

    $this->seed(FlyerProductsSeeder::class);
});

it('shows dedicated Bengali landing pages with prices and out-of-stock status', function () {
    $this->get(route('landing.ghee'))
        ->assertOk()
        ->assertSee('গাওয়া ঘি')
        ->assertSee('<html lang="bn">', false)
        ->assertSee('৫০০ গ্রাম')
        ->assertSee('১ কেজি')
        ->assertSee('ঘি-এর সুবাস')
        ->assertSee('গাওয়া ঘি-এর ছবি')
        ->assertSee('এই প্যাকটি আপাতত স্টকে নেই')
        ->assertSee('অ্যাকাউন্ট খোলার প্রয়োজন নেই');

    $this->get(route('landing.honey'))
        ->assertOk()
        ->assertSee('খাঁটি মধু')
        ->assertSee('রেসিপিতে ব্যবহার')
        ->assertSee('মজুত শেষ');
});

it('rejects a landing order while the selected variant has no stock', function () {
    $this->post(route('landing.order', 'ghee'), [
        'first_name' => 'Test Customer',
        'phone' => '01700000000',
        'district' => 'Dhaka',
        'address' => 'Test address',
        'variant' => 'ulia-ghee-500g',
    ])->assertSessionHasErrors('variant');

    expect(Order::count())->toBe(0);
});

it('creates a guest order at the database variant price without using the cart', function () {
    DB::table('color_product')
        ->join('colors', 'colors.id', '=', 'color_product.color_id')
        ->where('colors.slug', 'ulia-ghee-1kg')
        ->select('color_product.id')
        ->get()
        ->each(fn ($variant) => DB::table('color_product')->where('id', $variant->id)->update(['qnty' => 3]));

    $cartProduct = Product::where('slug', 'gaowa-ghi-500g')->firstOrFail();
    Cart::add([
        'id' => $cartProduct->id,
        'name' => $cartProduct->title,
        'qty' => 1,
        'price' => 950,
        'weight' => 0,
        'options' => ['slug' => $cartProduct->slug, 'image' => $cartProduct->image, 'color' => 'blank'],
    ]);

    $response = $this->post(route('landing.order', 'ghee'), [
        'first_name' => 'Test Customer',
        'phone' => '01700000000',
        'district' => 'Dhaka',
        'address' => 'Test address',
        'variant' => 'ulia-ghee-1kg',
        'price' => 1,
    ]);

    $response->assertOk()
        ->assertSee('আপনার অর্ডারটি গ্রহণ করা হয়েছে')
        ->assertSee('Test Customer');

    $order = Order::with('orderDetails')->firstOrFail();

    expect($order->user_id)->toBeNull()
        ->and($order->cart_type)->toBe('landing')
        ->and((float) $order->subtotal)->toBe(1800.0)
        ->and($order->orderDetails)->toHaveCount(1)
        ->and($order->orderDetails->first()->size)->toBe('১ কেজি')
        ->and((float) $order->orderDetails->first()->price)->toBe(1800.0)
        ->and(Cart::count())->toBe(1);
});
