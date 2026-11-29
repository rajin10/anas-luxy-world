<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use RuntimeException;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $source = public_path('storage/product-in/KQlqd1788006502-4000x1039.jpg');
        if (! File::isFile($source)) {
            throw new RuntimeException('Ulia Bazar homepage banner not found: '.$source);
        }

        $filename = 'uliabazar-home-banner.jpg';
        $destination = public_path('uploads/slider/'.$filename);
        File::ensureDirectoryExists(dirname($destination));
        File::copy($source, $destination);

        $slider = Slider::whereIn('image', [
            $filename,
            'KQlqd1788006502-4000x1039.jpg',
            'uliabazar-home-banner.png',
        ])->first();
        $sliderValues = [
            'image' => $filename,
            'url' => '/product',
            'status' => true,
            'is_feature' => false,
            'is_pop' => false,
            'is_sub' => false,
        ];

        if ($slider) {
            $slider->update($sliderValues);
        } else {
            Slider::create($sliderValues);
        }

        Slider::whereIn('image', ['KQlqd1788006502-4000x1039.jpg', 'uliabazar-home-banner.png'])->delete();

    }
}
