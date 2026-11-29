<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

class LocalDemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate(['slug' => 'vendor'], ['name' => 'Vendor']);
        $vendor = User::firstOrCreate(
            ['username' => 'local-demo-store'],
            [
                'role_id' => $role->id,
                'name' => 'Local Demo Store',
                'refer' => 0,
                'email' => 'local-demo-store@example.test',
                'phone' => '01000000000',
                'password' => Hash::make(Str::random(48)),
                'is_approved' => true,
                'status' => true,
                'cancel_attempt' => 0,
                'avatar' => 'default.png',
                'point' => 0,
                'joining_date' => now()->toDateString(),
                'joining_month' => now()->format('F'),
                'joining_year' => now()->year,
                'wallate' => 0,
            ]
        );

        $items = [
            [
                'category' => [
                    'name' => 'মধু ও প্রাকৃতিক মিষ্টি',
                    'slug' => 'honey-natural-sweeteners',
                    'description' => 'নাশতা, পানীয় ও রান্নায় ব্যবহারের জন্য মধু ও প্রাকৃতিক মিষ্টি।',
                    'cover' => 'demo-category-honey.jpg',
                ],
                'brand' => ['name' => 'HoneyRaj', 'slug' => 'honeyraj'],
                'title' => 'HoneyRaj Black Seed Flower Honey 500g',
                'slug' => 'honeyraj-black-seed-flower-honey-500g',
                'sku' => 'DEMO-HONEYRAJ-500G',
                'price' => 650,
                'unit' => '500g bottle',
                'pack_size' => '500 g',
                'container' => 'Bottle',
                'source_image' => '17670011109tVEr.jpg',
                'image' => 'demo-honeyraj-black-seed-honey-500g.jpg',
                'short_description' => 'Black seed flower honey in a 500 g bottle. Approximate demo price; confirm before sale.',
                'description' => 'The package identifies this as HoneyRaj Black Seed Flower Honey with a net weight of 500 g. Enjoy it as a sweetener with breakfast, tea, or recipes.',
            ],
            [
                'category' => [
                    'name' => 'ঘি ও দুগ্ধজাত পণ্য',
                    'slug' => 'ghee-dairy',
                    'description' => 'প্রতিদিনের রান্না ও বেকিংয়ের জন্য ঘি এবং দুগ্ধজাত পণ্য।',
                    'cover' => 'demo-category-ghee.jpg',
                ],
                'brand' => ['name' => 'Ulia Bazar', 'slug' => 'ghorer-bazar'],
                'title' => 'Ulia Bazar Ghee 1kg',
                'slug' => 'ghorer-bazar-ghee-1kg',
                'sku' => 'DEMO-ULIA-GHEE-1KG',
                'price' => 1500,
                'unit' => '1kg tin',
                'pack_size' => '1 kg',
                'container' => 'Tin',
                'source_image' => '1767097227mZrd9.jpg',
                'image' => 'demo-ghorer-bazar-ghee-1kg.jpg',
                'short_description' => 'Ghee in a 1 kg tin, as shown on the package. Approximate demo price; confirm before sale.',
                'description' => 'Ulia Bazar ghee in a 1 kg tin. Suitable for cooking and baking.',
            ],
            [
                'category' => [
                    'name' => 'রান্নার তেল',
                    'slug' => 'cooking-oils',
                    'description' => 'প্রতিদিনের খাবার ও ঐতিহ্যবাহী রান্নার জন্য তেল।',
                    'cover' => 'demo-category-oil.jpg',
                ],
                'brand' => ['name' => 'Shoonti Food', 'slug' => 'shoonti-food'],
                'title' => 'Shoonti Mustard Oil 5L',
                'slug' => 'shoonti-mustard-oil-5l',
                'sku' => 'DEMO-SHOONTI-MUSTARD-5L',
                'price' => 1650,
                'unit' => '5L bottle',
                'pack_size' => '5 L',
                'container' => 'Bottle',
                'source_image' => 'UaiPN1793514068-light-1000x1000.jpg',
                'image' => 'demo-shoonti-mustard-oil-5l.jpg',
                'short_description' => 'Mustard oil in a 5 L bottle. Approximate demo price; confirm before sale.',
                'description' => 'The Shoonti Food package is labeled Mustard Oil and shows a 5 L pack. Suitable for cooking and seasoning.',
            ],
            [
                'category' => [
                    'name' => 'খেজুর',
                    'slug' => 'dates',
                    'description' => 'নাশতা, মিষ্টান্ন ও পরিবেশনের জন্য প্যাকেটজাত খেজুর।',
                    'cover' => 'demo-category-dates.webp',
                ],
                'brand' => ['name' => 'Khejuri', 'slug' => 'khejuri'],
                'title' => 'Khejuri Ajwa Dates 1kg',
                'slug' => 'khejuri-ajwa-dates-1kg',
                'sku' => 'DEMO-KHEJURI-AJWA-1KG',
                'price' => 1200,
                'unit' => '1kg pack',
                'pack_size' => '1 kg',
                'container' => 'Sealed pack',
                'source_image' => 'TY03p1782300772.webp',
                'image' => 'demo-khejuri-ajwa-dates-1kg.webp',
                'short_description' => 'Ajwa dates in a 1 kg pack. Approximate demo price; confirm before sale.',
                'description' => 'The Khejuri package is labeled Ajwa Dates and shows a net weight of 1 kg. Serve as a snack or use in desserts.',
            ],
            [
                'category' => [
                    'name' => 'বাদাম ও বীজ',
                    'slug' => 'nuts-seeds',
                    'description' => 'নাশতা ও ঘরোয়া রান্নার জন্য প্যাকেটজাত বাদাম ও বীজ।',
                    'cover' => 'demo-category-nuts.jpg',
                ],
                'brand' => ['name' => 'Ulia Bazar', 'slug' => 'ghorer-bazar'],
                'title' => 'Ulia Bazar Cashew Nuts (কাজু বাদাম) 500g',
                'slug' => 'ghorer-bazar-cashew-nuts-500g',
                'sku' => 'DEMO-ULIA-CASHEW-500G',
                'price' => 750,
                'unit' => '500g pack',
                'pack_size' => '500 g',
                'container' => 'Sealed pack',
                'source_image' => 'xmShY1767096349.jpg',
                'image' => 'demo-ghorer-bazar-cashew-nuts-500g.jpg',
                'short_description' => 'Cashew nuts (কাজু বাদাম) in a 500 g pack. Approximate demo price; confirm before sale.',
                'description' => 'Ulia Bazar cashew nuts (কাজু বাদাম) in a 500 g pack.',
            ],
        ];

        foreach ($items as $index => $item) {
            $productImage = $this->copyProductImage($item['source_image'], 'product', $item['image']);
            $categoryImage = $this->copyProductImage($item['source_image'], 'category', $item['category']['cover']);

            $category = Category::updateOrCreate(
                ['slug' => $item['category']['slug']],
                [
                    'name' => $item['category']['name'],
                    'status' => true,
                    'is_feature' => true,
                    'pos' => $index + 1,
                    'description' => $item['category']['description'],
                    'cover_photo' => $categoryImage,
                    'is_shown_on_homepage' => true,
                ]
            );

            $brand = Brand::firstOrCreate(
                ['slug' => $item['brand']['slug']],
                [
                    'name' => $item['brand']['name'],
                    'status' => true,
                    'description' => 'Brand name shown on the product packaging.',
                ]
            );
            if ($brand->name !== $item['brand']['name']) {
                $brand->update(['name' => $item['brand']['name']]);
            }

            $product = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $vendor->id,
                    'brand_id' => $brand->id,
                    'title' => $item['title'],
                    'short_description' => $item['short_description'],
                    'full_description' => $item['description']."\n\nApproximate demo price for local development; verify price and stock before live sale.",
                    'spec' => json_encode([
                        ['label' => 'Brand', 'value' => $item['brand']['name']],
                        ['label' => 'Product', 'value' => $item['title']],
                        ['label' => 'Pack size', 'value' => $item['pack_size']],
                        ['label' => 'Packaging', 'value' => $item['container']],
                    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'regular_price' => (string) $item['price'],
                    'whole_price' => null,
                    'buying_price' => null,
                    'dis_type' => null,
                    'discount_price' => null,
                    'quantity' => 25,
                    'unit' => $item['unit'],
                    'image' => $productImage,
                    'shipping_charge' => false,
                    'point' => 0,
                    'reach' => 0,
                    'status' => true,
                    'is_aproved' => 1,
                    'is_shown_on_homepage' => true,
                    'is_related' => false,
                    'is_variable' => false,
                    'type' => 0,
                    'download_able' => false,
                    'refer' => 0,
                    'sku' => $item['sku'],
                    'prdct_extra_msg' => 'Approximate demo price; confirm before live sale.',
                ]
            );

            $product->categories()->sync([$category->id]);
        }

        $this->command?->info('Seeded five local demo products and five categories with approximate prices.');
    }

    private function copyProductImage(string $sourceName, string $destinationFolder, string $destinationName): string
    {
        $source = public_path('storage/product-in/'.$sourceName);
        if (! File::isFile($source)) {
            throw new RuntimeException('Product source image not found: '.$source);
        }

        $destination = public_path('uploads/'.$destinationFolder.'/'.$destinationName);
        File::ensureDirectoryExists(dirname($destination));
        File::copy($source, $destination);

        return $destinationName;
    }
}
