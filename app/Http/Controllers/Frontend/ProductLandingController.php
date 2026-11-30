<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Tracking\TrackingEvents;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductLandingController extends Controller
{
    private const LANDINGS = [
        'ghee' => [
            'product_slug' => 'gaowa-ghi-500g',
            'title' => 'গাওয়া ঘি',
            'eyebrow' => 'উলিয়াবাজারের বিশেষ পণ্য',
            'headline' => 'রান্নায় ঘি-এর সুবাস, পরিবেশনে ঘরোয়া ছোঁয়া',
            'description' => 'ভাত, খিচুড়ি, পোলাও, রুটি ও মিষ্টান্ন—প্রিয় খাবারে যোগ করুন গাওয়া ঘি-এর সমৃদ্ধ স্বাদ। নিজের প্রয়োজনমতো ৫০০ গ্রাম বা ১ কেজি প্যাক বেছে নিন।',
            'highlights' => [
                ['title' => 'ঘি-এর ঘ্রাণ', 'copy' => 'খিচুড়ি, পোলাও বা ভাতের সঙ্গে পরিবেশনে ঘরোয়া স্বাদের ছোঁয়া।'],
                ['title' => 'মিষ্টি ও নাশতা', 'copy' => 'রুটি, পরোটা, পায়েস বা হালুয়ায় ব্যবহার করুন পছন্দমতো।'],
                ['title' => 'দুই মাপের প্যাক', 'copy' => 'পরিবারের ব্যবহার অনুযায়ী ৫০০ গ্রাম অথবা ১ কেজি বেছে নিন।'],
                ['title' => 'সরাসরি অর্ডার', 'copy' => 'নাম, ফোন ও ঠিকানা দিয়ে অ্যাকাউন্ট ছাড়াই অর্ডার দিন।'],
            ],
            'trust' => ['৫০০ গ্রাম ও ১ কেজি প্যাক', 'ক্যাশ অন ডেলিভারি', 'ফোনে অর্ডার নিশ্চিতকরণ'],
            'image_alt' => 'গাওয়া ঘি-এর ছবি',
            'accent' => 'ghee',
        ],
        'honey' => [
            'product_slug' => 'khati-modhu-500g',
            'title' => 'খাঁটি মধু',
            'eyebrow' => 'উলিয়াবাজারের বিশেষ পণ্য',
            'headline' => 'প্রতিদিনের খাবারে মধুর মিষ্টি স্বাদ',
            'description' => 'চা, দই, রুটি, নাশতা ও ঘরোয়া মিষ্টান্নে ব্যবহার করুন খাঁটি মধু। আপনার পরিবারের প্রয়োজন অনুযায়ী ৫০০ গ্রাম বা ১ কেজি প্যাক নির্বাচন করুন।',
            'highlights' => [
                ['title' => 'চা ও পানীয়', 'copy' => 'চা বা পছন্দের পানীয়ে যোগ করুন মধুর মিষ্টি স্বাদ।'],
                ['title' => 'নাশতার সঙ্গী', 'copy' => 'রুটি, টোস্ট বা দইয়ের সঙ্গে পরিবেশন করুন।'],
                ['title' => 'রেসিপিতে ব্যবহার', 'copy' => 'ঘরোয়া মিষ্টান্ন ও পছন্দের রেসিপিতে পরিমাণমতো যোগ করুন।'],
                ['title' => 'দুই মাপের প্যাক', 'copy' => 'দৈনন্দিন ব্যবহার বা পরিবারের প্রয়োজনমতো প্যাক বেছে নিন।'],
            ],
            'trust' => ['৫০০ গ্রাম ও ১ কেজি প্যাক', 'ক্যাশ অন ডেলিভারি', 'ফোনে অর্ডার নিশ্চিতকরণ'],
            'image_alt' => 'খাঁটি মধুর ছবি',
            'accent' => 'honey',
        ],
    ];

    public function ghee(Request $request)
    {
        return $this->show('ghee', $request);
    }

    public function honey(Request $request)
    {
        return $this->show('honey', $request);
    }

    private function show(string $landingKey, Request $request)
    {
        $landing = self::LANDINGS[$landingKey];
        $product = Product::with('images')
            ->where('slug', $landing['product_slug'])
            ->where('status', true)
            ->firstOrFail();

        $product->increment('reach');

        $variants = DB::table('color_product')
            ->join('colors', 'colors.id', '=', 'color_product.color_id')
            ->where('color_product.product_id', $product->id)
            ->where('colors.status', true)
            ->select('colors.slug', 'colors.name', 'color_product.price', 'color_product.qnty')
            ->orderBy('color_product.price')
            ->get();

        try {
            app(TrackingEvents::class)->viewContent(
                $request,
                $product,
                (float) ($variants->min('price') ?: $product->regular_price)
            );
        } catch (\Throwable $e) {
            report($e);
        }

        return view('frontend.landing-products.show', compact('landing', 'product', 'variants'));
    }
}
