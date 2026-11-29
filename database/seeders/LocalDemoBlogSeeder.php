<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use RuntimeException;

class LocalDemoBlogSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('username', 'local-demo-store')->firstOrFail();
        $blogDirectory = public_path('uploads/blogs');
        File::ensureDirectoryExists($blogDirectory);

        $posts = [
            [
                'title' => 'মধু কেনার আগে প্যাকেটের তথ্য দেখুন',
                'product_slug' => 'honeyraj-black-seed-flower-honey-500g',
                'category_slug' => 'honey-natural-sweeteners',
                'thumbnail' => 'ulia-demo-blog-honey.jpg',
                'description' => '<p>মধু নাশতা, চা বা ঘরোয়া রেসিপিতে ব্যবহার করা যায়। কেনার সময় প্যাকেটের উপাদান, ওজন এবং মেয়াদ দেখে নিন। ব্যবহারের পর পাত্রের ঢাকনা বন্ধ করে শুকনো স্থানে রাখুন।</p><p><strong>নমুনা লেখা:</strong> প্রকাশের আগে আপনার নিজস্ব পণ্যের তথ্য ও পরামর্শ দিয়ে এই নিবন্ধটি সম্পাদনা করুন।</p>',
            ],
            [
                'title' => 'ঘি সংরক্ষণ ও রান্নায় ব্যবহারের সহজ টিপস',
                'product_slug' => 'ghorer-bazar-ghee-1kg',
                'category_slug' => 'ghee-dairy',
                'thumbnail' => 'ulia-demo-blog-ghee.jpg',
                'description' => '<p>ভাত, খিচুড়ি বা নানা রান্নায় স্বাদ অনুযায়ী পরিমিত ঘি ব্যবহার করা যায়। পাত্রে পানি বা ভেজা চামচ ব্যবহার করবেন না; ব্যবহারের পর ঢাকনা ভালোভাবে বন্ধ রাখুন।</p><p><strong>নমুনা লেখা:</strong> প্রকাশের আগে আপনার নিজস্ব পণ্যের তথ্য ও পরামর্শ দিয়ে এই নিবন্ধটি সম্পাদনা করুন।</p>',
            ],
            [
                'title' => 'সরিষার তেল দিয়ে ঘরোয়া রান্নায় স্বাদ আনুন',
                'product_slug' => 'shoonti-mustard-oil-5l',
                'category_slug' => 'cooking-oils',
                'thumbnail' => 'ulia-demo-blog-mustard-oil.jpg',
                'description' => '<p>সরিষার তেলের পরিচিত ঘ্রাণ অনেক ঘরোয়া রান্নার স্বাদে আলাদা মাত্রা যোগ করে। রান্নার ধরন অনুযায়ী পরিমাণ ঠিক করুন এবং বোতলটি সরাসরি রোদ থেকে দূরে রাখুন।</p><p><strong>নমুনা লেখা:</strong> প্রকাশের আগে আপনার নিজস্ব পণ্যের তথ্য ও পরামর্শ দিয়ে এই নিবন্ধটি সম্পাদনা করুন।</p>',
            ],
            [
                'title' => 'খেজুর নাশতা ও মিষ্টান্নে যেভাবে পরিবেশন করবেন',
                'product_slug' => 'khejuri-ajwa-dates-1kg',
                'category_slug' => 'dates',
                'thumbnail' => 'ulia-demo-blog-dates.webp',
                'description' => '<p>খেজুর নাশতা হিসেবে বা পায়েস ও ঘরোয়া মিষ্টান্নে ব্যবহার করা যায়। প্যাকেট খোলার পর অবশিষ্ট খেজুর পরিষ্কার, বায়ুরোধী পাত্রে রাখুন এবং প্যাকেটের সংরক্ষণ নির্দেশনা মেনে চলুন।</p><p><strong>নমুনা লেখা:</strong> প্রকাশের আগে আপনার নিজস্ব পণ্যের তথ্য ও পরামর্শ দিয়ে এই নিবন্ধটি সম্পাদনা করুন।</p>',
            ],
            [
                'title' => 'কাজুবাদাম সতেজ রাখার সংরক্ষণ কৌশল',
                'product_slug' => 'ghorer-bazar-cashew-nuts-500g',
                'category_slug' => 'nuts-seeds',
                'thumbnail' => 'ulia-demo-blog-cashews.jpg',
                'description' => '<p>কাজুবাদাম নাশতা, মিষ্টান্ন বা ঘরোয়া রান্নায় ব্যবহার করা যায়। প্যাকেট খোলার পর বাদাম শুকনো ও বায়ুরোধী পাত্রে রাখুন, যাতে আর্দ্রতা ও বাইরের গন্ধ থেকে সুরক্ষিত থাকে।</p><p><strong>নমুনা লেখা:</strong> প্রকাশের আগে আপনার নিজস্ব পণ্যের তথ্য ও পরামর্শ দিয়ে এই নিবন্ধটি সম্পাদনা করুন।</p>',
            ],
        ];

        foreach ($posts as $post) {
            $product = Product::where('slug', $post['product_slug'])->firstOrFail();
            $category = Category::where('slug', $post['category_slug'])->firstOrFail();
            $source = public_path('uploads/product/'.$product->image);
            if (! File::isFile($source)) {
                throw new RuntimeException('Blog source image not found: '.$source);
            }

            File::copy($source, $blogDirectory.'/'.$post['thumbnail']);
            Blog::updateOrCreate(
                ['title' => $post['title']],
                [
                    'user_id' => $author->id,
                    'category_id' => $category->id,
                    'thumbnail' => $post['thumbnail'],
                    'description' => $post['description'],
                    'status' => true,
                    'is_admin' => false,
                ]
            );
        }

        $this->command?->info('Seeded five Bengali Ulia Bazar demo blog posts.');
    }
}
