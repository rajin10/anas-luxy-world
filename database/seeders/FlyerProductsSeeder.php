<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class FlyerProductsSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'slug' => 'khati-modhu-500g',
                'sku' => 'ULIA-HONEY',
                'title' => 'খাঁটি মধু',
                'category' => 'honey-natural-sweeteners',
                'price' => 650,
                'unit' => 'প্যাক',
                'short_description' => 'চা, নাশতা ও ঘরোয়া খাবারে ব্যবহারের জন্য খাঁটি মধু। ৫০০ গ্রাম ও ১ কেজি প্যাক বেছে নিন।',
                'description' => 'চা, দই, রুটি বা ঘরোয়া খাবারের সঙ্গে পরিবেশনের জন্য খাঁটি মধু। ৫০০ গ্রাম ও ১ কেজি প্যাক পাওয়া যায়।',
                'spec' => [['label' => 'প্যাকের মাপ', 'value' => '৫০০ গ্রাম ও ১ কেজি']],
                'image' => 'ulia-honey-500g-main.jpg',
                'gallery' => ['ulia-honey-500g-gallery-1.jpg'],
                'is_variable' => true,
                'variants' => [
                    ['slug' => 'ulia-honey-500g', 'name' => '৫০০ গ্রাম', 'code' => '#d4a548', 'price' => 650],
                    ['slug' => 'ulia-honey-1kg', 'name' => '১ কেজি', 'code' => '#b77a24', 'price' => 1250],
                ],
            ],
            [
                'slug' => 'gaowa-ghi-500g',
                'sku' => 'ULIA-GHEE',
                'title' => 'গাওয়া ঘি',
                'category' => 'ghee-dairy',
                'price' => 950,
                'unit' => 'প্যাক',
                'short_description' => 'রান্না ও পরিবেশনের জন্য গাওয়া ঘি। ৫০০ গ্রাম ও ১ কেজি প্যাক বেছে নিন।',
                'description' => 'ভাত, খিচুড়ি, রুটি ও ঘরোয়া রান্নায় ব্যবহারের জন্য গাওয়া ঘি। ৫০০ গ্রাম ও ১ কেজি প্যাক পাওয়া যায়।',
                'spec' => [['label' => 'প্যাকের মাপ', 'value' => '৫০০ গ্রাম ও ১ কেজি']],
                'image' => 'ulia-ghee-500g-main.jpg',
                'gallery' => ['ulia-ghee-500g-gallery-1.jpg'],
                'is_variable' => true,
                'variants' => [
                    ['slug' => 'ulia-ghee-500g', 'name' => '৫০০ গ্রাম', 'code' => '#dfc778', 'price' => 950],
                    ['slug' => 'ulia-ghee-1kg', 'name' => '১ কেজি', 'code' => '#c29d42', 'price' => 1800],
                ],
            ],
            [
                'slug' => 'ghani-bhanga-shorishar-tel-1l',
                'sku' => 'ULIA-MUSTARD-OIL-1L',
                'title' => 'ঘানি-ভাঙা সরিষার তেল (১ লিটার)',
                'category' => 'cooking-oils',
                'price' => 330,
                'unit' => '1 L bottle',
                'short_description' => 'রান্না ও ভর্তায় ব্যবহারের জন্য ঘানি-ভাঙা সরিষার তেল। পরিমাণ ১ লিটার।',
                'description' => 'প্রতিদিনের রান্না, ভর্তা ও ঐতিহ্যবাহী খাবারে ব্যবহারের জন্য সরিষার তেল। পরিমাণ ১ লিটার।',
                'spec' => [['label' => 'পরিমাণ', 'value' => '১ লিটার']],
                'image' => 'ulia-mustard-oil-1l-main.jpg',
                'gallery' => ['ulia-mustard-oil-1l-gallery-1.jpg'],
            ],
            [
                'slug' => 'khejur-gur-500g',
                'sku' => 'ULIA-DATE-JAGGERY-500G',
                'title' => 'খেজুরের গুড় (৫০০ গ্রাম)',
                'category' => 'honey-natural-sweeteners',
                'price' => 300,
                'unit' => '500 g pack',
                'short_description' => 'পিঠা, পায়েস ও মিষ্টান্নে ব্যবহারের জন্য খেজুরের গুড়। নেট পরিমাণ ৫০০ গ্রাম।',
                'description' => 'পিঠা, পায়েস, মিষ্টান্ন ও ঘরোয়া খাবারে ব্যবহারের জন্য খেজুরের গুড়। নেট পরিমাণ ৫০০ গ্রাম।',
                'spec' => [['label' => 'পরিমাণ', 'value' => '৫০০ গ্রাম']],
                'image' => 'ulia-date-jaggery-500g-main.jpg',
                'gallery' => ['ulia-date-jaggery-500g-gallery-1.jpg'],
            ],
            [
                'slug' => 'holud-gura-200g',
                'sku' => 'ULIA-TURMERIC-200G',
                'title' => 'হলুদ গুঁড়া (২০০ গ্রাম)',
                'category' => 'spices',
                'price' => 150,
                'unit' => '200 g pack',
                'short_description' => 'প্রতিদিনের রান্নায় ব্যবহারের জন্য হলুদ গুঁড়া। নেট পরিমাণ ২০০ গ্রাম।',
                'description' => 'তরকারি, ডাল ও ঘরোয়া রান্নায় ব্যবহারের জন্য হলুদ গুঁড়া। নেট পরিমাণ ২০০ গ্রাম।',
                'spec' => [['label' => 'পরিমাণ', 'value' => '২০০ গ্রাম']],
                'image' => 'ulia-turmeric-200g-main.jpg',
                'gallery' => ['ulia-turmeric-200g-gallery-1.jpg'],
            ],
            [
                'slug' => 'morich-gura-200g',
                'sku' => 'ULIA-CHILI-200G',
                'title' => 'মরিচ গুঁড়া (২০০ গ্রাম)',
                'category' => 'spices',
                'price' => 150,
                'unit' => '200 g pack',
                'short_description' => 'প্রতিদিনের রান্নায় ব্যবহারের জন্য মরিচ গুঁড়া। নেট পরিমাণ ২০০ গ্রাম।',
                'description' => 'তরকারি, ভর্তা ও ঘরোয়া রান্নায় ব্যবহারের জন্য মরিচ গুঁড়া। নেট পরিমাণ ২০০ গ্রাম।',
                'spec' => [['label' => 'পরিমাণ', 'value' => '২০০ গ্রাম']],
                'image' => 'ulia-chili-200g-main.jpg',
                'gallery' => ['ulia-chili-200g-gallery-1.jpg'],
            ],
            [
                'slug' => 'superfood-chia-seed-200g',
                'sku' => 'ULIA-CHIA-200G',
                'title' => 'সুপারফুড চিয়া সিড (২০০ গ্রাম)',
                'category' => 'nuts-seeds',
                'price' => 250,
                'unit' => '200 g pack',
                'short_description' => 'স্মুদি, দই ও নাশতায় মেশানোর জন্য চিয়া সিড। নেট পরিমাণ ২০০ গ্রাম।',
                'description' => 'স্মুদি, দই, ওটস ও নাশতায় মেশানোর জন্য চিয়া সিড। নেট পরিমাণ ২০০ গ্রাম।',
                'spec' => [['label' => 'পরিমাণ', 'value' => '২০০ গ্রাম']],
                'image' => 'ulia-chia-200g-main.jpg',
                'gallery' => ['ulia-chia-200g-gallery-1.jpg'],
            ],
        ];

        $categoryDefinitions = [
            'honey-natural-sweeteners' => [
                'name' => 'মধু ও প্রাকৃতিক মিষ্টি',
                'description' => 'মধু ও প্রাকৃতিক মিষ্টি।',
                'cover_photo' => 'ulia-honey-category.jpg',
            ],
            'ghee-dairy' => [
                'name' => 'ঘি ও দুগ্ধজাত পণ্য',
                'description' => 'ঘি ও দুগ্ধজাত পণ্য।',
                'cover_photo' => 'ulia-ghee-category.jpg',
            ],
            'cooking-oils' => [
                'name' => 'রান্নার তেল',
                'description' => 'রান্না ও পরিবেশনের জন্য তেল।',
                'cover_photo' => 'ulia-oil-category.jpg',
            ],
            'spices' => [
                'name' => 'মসলা',
                'description' => 'প্রতিদিনের রান্নার জন্য মসলা।',
                'cover_photo' => 'ulia-spices-category.jpg',
            ],
            'nuts-seeds' => [
                'name' => 'বাদাম ও বীজ',
                'description' => 'নাশতা ও রান্নার জন্য বীজ ও বাদাম।',
                'cover_photo' => 'ulia-seeds-category.jpg',
            ],
        ];

        foreach ($products as $product) {
            foreach (array_merge([$product['image']], $product['gallery']) as $image) {
                if (! is_file(public_path('uploads/product/catalog/'.$image))) {
                    throw new RuntimeException('Flyer product image not found: '.$image);
                }
            }
        }

        foreach ($categoryDefinitions as $details) {
            if (! is_file(public_path('uploads/category/'.$details['cover_photo']))) {
                throw new RuntimeException('Flyer category image not found: '.$details['cover_photo']);
            }
        }

        $vendorRole = Role::firstOrCreate(['slug' => 'vendor'], ['name' => 'Vendor']);
        $vendor = User::where('username', 'local-demo-store')->where('role_id', $vendorRole->id)->firstOrFail();
        $brand = Brand::firstOrCreate(
            ['slug' => 'ghorer-bazar'],
            ['name' => 'Ulia Bazar', 'status' => true]
        );

        $categories = [];

        foreach ($categoryDefinitions as $slug => $details) {
            $categories[$slug] = Category::firstOrCreate(
                ['slug' => $slug],
                [
                    ...$details,
                    'status' => true,
                    'is_feature' => false,
                    'pos' => count($categories) + 1,
                    'is_shown_on_homepage' => true,
                ]
            );
        }

        foreach ($products as $item) {
            $product = Product::firstOrCreate(
                ['slug' => $item['slug']],
                [
                    'user_id' => $vendor->id,
                    'brand_id' => $brand->id,
                    'title' => $item['title'],
                    'short_description' => $item['short_description'],
                    'full_description' => $item['description'],
                    'spec' => json_encode($item['spec'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'regular_price' => (string) $item['price'],
                    'quantity' => 0,
                    'unit' => $item['unit'],
                    'image' => 'catalog/'.$item['image'],
                    'shipping_charge' => false,
                    'point' => 0,
                    'reach' => 0,
                    'status' => true,
                    'is_aproved' => 1,
                    'is_shown_on_homepage' => true,
                    'is_related' => false,
                    'is_variable' => $item['is_variable'] ?? false,
                    'type' => 0,
                    'download_able' => false,
                    'refer' => 0,
                    'sku' => $item['sku'],
                ]
            );

            if (! empty($item['variants']) && ! $product->is_variable) {
                $product->forceFill([
                    'title' => $item['title'],
                    'short_description' => $item['short_description'],
                    'full_description' => $item['description'],
                    'spec' => json_encode($item['spec'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    'regular_price' => (string) $item['price'],
                    'quantity' => 0,
                    'unit' => $item['unit'],
                    'image' => 'catalog/'.$item['image'],
                    'is_variable' => true,
                    'sku' => $item['sku'],
                ])->save();
            }

            $product->categories()->syncWithoutDetaching([$categories[$item['category']]->id]);

            foreach ($item['gallery'] as $image) {
                $product->images()->firstOrCreate(
                    ['name' => 'catalog/'.$image],
                    ['section' => 'gallery']
                );
            }

            foreach ($item['variants'] ?? [] as $variant) {
                $color = Color::firstOrCreate(
                    ['slug' => $variant['slug']],
                    [
                        'name' => $variant['name'],
                        'code' => $variant['code'],
                        'status' => true,
                    ]
                );

                $variantExists = DB::table('color_product')
                    ->where('product_id', $product->id)
                    ->where('color_id', $color->id)
                    ->exists();

                if (! $variantExists) {
                    DB::table('color_product')->insert([
                        'product_id' => $product->id,
                        'color_id' => $color->id,
                        'price' => $variant['price'],
                        'qnty' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        $this->command?->info('Seeded seven flyer products with unbranded image galleries.');
    }
}
