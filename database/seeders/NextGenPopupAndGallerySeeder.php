<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class NextGenPopupAndGallerySeeder extends Seeder
{
    /**
     * 1) Seed / refresh offer popup text + image (Global NextGen).
     * 2) Seed product gallery rows using each simple product's featured thumbnail.
     *
     * Safe to re-run. Does NOT delete products/categories.
     *
     * Run:
     *   php artisan db:seed --class=NextGenPopupAndGallerySeeder
     */
    public function run()
    {
        $now = now();

        $this->seedOfferPopup($now);
        $this->seedProductGalleries($now);
        $this->fixLocalizedPlainFields();

        $this->command?->info('Offer popup + product galleries seeded successfully.');
    }

    /**
     * Adv banners are NOT Spatie-translatable — strip accidental {"en":"..."} JSON.
     * Slider short_description/moredesc ARE now translatable on Slider model.
     */
    protected function fixLocalizedPlainFields()
    {
        $advs = DB::table('advs')->get();
        foreach ($advs as $adv) {
            $update = [];
            foreach (['heading1', 'sub_heading1', 'heading2', 'sub_heading2', 'heading3', 'sub_heading3'] as $col) {
                $val = $adv->{$col};
                if (is_string($val) && strpos(ltrim($val), '{') === 0) {
                    $decoded = json_decode($val, true);
                    if (is_array($decoded) && isset($decoded['en'])) {
                        $update[$col] = $decoded['en'];
                    }
                }
            }
            if ($update) {
                DB::table('advs')->where('id', $adv->id)->update($update);
            }
        }

        // Ensure slider short_description / moredesc are valid {"en":"..."} for Spatie
        $sliders = DB::table('sliders')->get();
        foreach ($sliders as $slider) {
            $update = [];
            foreach (['short_description', 'moredesc'] as $col) {
                $val = $slider->{$col};
                if ($val === null || $val === '') {
                    continue;
                }
                if (is_string($val) && strpos(ltrim($val), '{') !== 0) {
                    $update[$col] = json_encode(['en' => $val]);
                }
            }
            if ($update) {
                DB::table('sliders')->where('id', $slider->id)->update($update);
            }
        }

        $this->command?->info('Slider/Adv text localization normalized.');
    }

    protected function seedOfferPopup($now)
    {
        $imageName = 'ng_popup.jpg';
        $dest = public_path('images/offerpopup/' . $imageName);

        if (!File::exists($dest)) {
            $candidates = [
                public_path('images/slider/ng_slide_1.jpg'),
                public_path('images/layoutads/ng_banner_1.jpg'),
                public_path('images/offerpopup/popup_68c005bc5ef90.jpg'),
                public_path('images/offerpopup/default.jpg'),
            ];

            foreach ($candidates as $src) {
                if (File::exists($src)) {
                    File::ensureDirectoryExists(public_path('images/offerpopup'));
                    File::copy($src, $dest);
                    break;
                }
            }
        }

        // Prefer existing image if copy still failed
        if (!File::exists($dest)) {
            if (File::exists(public_path('images/offerpopup/popup_68c005bc5ef90.jpg'))) {
                $imageName = 'popup_68c005bc5ef90.jpg';
            } elseif (File::exists(public_path('images/offerpopup/default.jpg'))) {
                $imageName = 'default.jpg';
            }
        }

        $payload = [
            'enable_popup' => 1,
            'image' => $imageName,
            'heading' => json_encode(['en' => 'Welcome to Global NextGen Medical Science']),
            'heading_color' => '#0d6efd',
            'subheading' => json_encode(['en' => 'Trusted Diagnostics for Hospitals & Labs']),
            'subheading_color' => '#212529',
            'description' => json_encode(['en' => 'Shop rapid test kits, analyzers, diabetes care and hospital consumables — quality IVD solutions across India with export support.']),
            'description_text_color' => '#495057',
            'enable_button' => 1,
            'button_text' => json_encode(['en' => 'Explore Products']),
            'button_link' => '/',
            'button_text_color' => '#ffffff',
            'button_color' => '#0d6efd',
            'updated_at' => $now,
        ];

        $existing = DB::table('offer_popups')->orderBy('id')->first();

        if ($existing) {
            DB::table('offer_popups')->where('id', $existing->id)->update($payload);
        } else {
            $payload['created_at'] = $now;
            DB::table('offer_popups')->insert($payload);
        }

        $this->command?->info('Offer popup updated.');
    }

    protected function seedProductGalleries($now)
    {
        $galleryDir = public_path('images/simple_products/gallery');
        File::ensureDirectoryExists($galleryDir);

        // Soft-delete aware cleanup of previous seeded galleries for current products
        DB::table('product_galleries')->delete();

        $products = DB::table('simple_products')
            ->whereNull('deleted_at')
            ->select('id', 'thumbnail', 'hover_thumbnail', 'product_name')
            ->get();

        $inserted = 0;

        foreach ($products as $product) {
            $thumb = $product->thumbnail ?: $product->hover_thumbnail;
            if (!$thumb) {
                continue;
            }

            $sourcePath = public_path('images/simple_products/' . $thumb);
            if (!File::exists($sourcePath)) {
                $this->command?->warn("Missing thumbnail for product #{$product->id}: {$thumb}");
                continue;
            }

            // Keep a stable gallery filename per product (re-run friendly)
            $ext = pathinfo($thumb, PATHINFO_EXTENSION) ?: 'jpg';
            $galleryName = 'gallery_seed_' . $product->id . '.' . $ext;
            $destPath = $galleryDir . DIRECTORY_SEPARATOR . $galleryName;

            File::copy($sourcePath, $destPath);

            DB::table('product_galleries')->insert([
                'product_id' => $product->id,
                'image' => $galleryName,
                'deleted_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Optional 2nd slide from hover image if different & exists
            $hover = $product->hover_thumbnail;
            if ($hover && $hover !== $thumb) {
                $hoverSrc = public_path('images/simple_products/' . $hover);
                if (File::exists($hoverSrc)) {
                    $hoverExt = pathinfo($hover, PATHINFO_EXTENSION) ?: 'jpg';
                    $hoverName = 'gallery_seed_' . $product->id . '_hover.' . $hoverExt;
                    File::copy($hoverSrc, $galleryDir . DIRECTORY_SEPARATOR . $hoverName);

                    DB::table('product_galleries')->insert([
                        'product_id' => $product->id,
                        'image' => $hoverName,
                        'deleted_at' => null,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            $inserted++;
        }

        $this->command?->info("Product galleries seeded for {$inserted} products.");
    }
}
