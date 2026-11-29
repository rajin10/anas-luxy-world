<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Seed the CMS pages linked from the storefront footer.
     *
     * `name` doubles as the URL slug (route('page', ['slug' => $name]))
     * and is matched by pageController@pageshow via where('name', $slug).
     * Rows are idempotent (updateOrCreate keyed on name) and editable in admin.
     */
    public function run(): void
    {
        $pages = [
            [
                'name' => 'about',
                'title' => 'আমাদের সম্পর্কে',
                'position' => 1,
                'body' => <<<'HTML'
<h1>উলিয়া বাজারে স্বাগতম</h1>
<p>উলিয়া বাজারে দৈনন্দিন বাজারের প্রয়োজনীয় পণ্য সহজে খুঁজে পাওয়ার জন্য আমরা কাজ করছি। মধু, ঘি, রান্নার তেল, খেজুর ও বাদামের মতো পণ্য এক জায়গায় দেখুন।</p>
<p>পণ্যের প্যাকেটের তথ্য, দাম ও প্রাপ্যতা অর্ডারের আগে যাচাই করুন। কোনো প্রশ্ন থাকলে আমাদের <a href="/contact/form">যোগাযোগ পাতায়</a> বার্তা দিন।</p>
HTML,
            ],
            [
                'name' => 'privacy-policy',
                'title' => 'গোপনীয়তা নীতি',
                'position' => 2,
                'body' => <<<'HTML'
<h1>গোপনীয়তা নীতি</h1>
<p>অর্ডার গ্রহণ, ডেলিভারি ও গ্রাহকসেবা দেওয়ার জন্য প্রয়োজনীয় তথ্য—যেমন নাম, ফোন নম্বর ও ঠিকানা—ব্যবহার করা হতে পারে।</p>
<p>আপনার তথ্য সম্পর্কে কোনো প্রশ্ন বা অনুরোধ থাকলে আমাদের <a href="/contact/form">যোগাযোগ পাতায়</a> জানান। এই নমুনা নীতিমালা প্রকাশের আগে উলিয়া বাজারের প্রকৃত প্রক্রিয়া অনুযায়ী যাচাই করুন।</p>
HTML,
            ],
            [
                'name' => 'terms-and-conditions',
                'title' => 'শর্তাবলি',
                'position' => 3,
                'body' => <<<'HTML'
<h1>শর্তাবলি</h1>
<p>ওয়েবসাইটে প্রদর্শিত পণ্যের প্রাপ্যতা ও দাম অর্ডার নিশ্চিত করার সময় পুনরায় যাচাই করা হতে পারে। অর্ডার দেওয়ার আগে পণ্যের বিবরণ ও পরিমাণ দেখে নিন।</p>
<p>এই নমুনা শর্তাবলি প্রকাশের আগে ডেলিভারি, অর্ডার বাতিল ও পেমেন্টের প্রকৃত নিয়ম অনুযায়ী সম্পাদনা করুন।</p>
HTML,
            ],
            [
                'name' => 'refund-policy',
                'title' => 'ফেরত ও সমাধান নীতি',
                'position' => 4,
                'body' => <<<'HTML'
<h1>ফেরত ও সমাধান নীতি</h1>
<p>ভুল বা ক্ষতিগ্রস্ত পণ্য পেলে অর্ডারের তথ্যসহ দ্রুত আমাদের <a href="/contact/form">যোগাযোগ পাতায়</a> জানান, যাতে বিষয়টি যাচাই করে সহায়তা করা যায়।</p>
<p>ফেরত, পরিবর্তন ও অর্থ ফেরতের নির্দিষ্ট শর্তাবলি উলিয়া বাজারের প্রকৃত ব্যবস্থার সঙ্গে মিলিয়ে প্রকাশের আগে যোগ করুন।</p>
HTML,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['name' => $page['name']],
                array_merge($page, ['status' => true]),
            );
        }
    }
}
