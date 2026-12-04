<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class NextGenDemoSeeder extends Seeder
{
    /**
     * Demo content for Global NextGen Medical Science (India).
     * Safe to re-run: clears & reseeds storefront content tables.
     */
    public function run()
    {
        $now = now();

        $this->seedEssentials($now);
        $this->seedBranding($now);
        $this->seedPages($now);
        $this->seedCatalog($now);
        $this->seedStorefront($now);
        $this->seedProducts($now);

        // Popup text + product galleries (featured image as gallery)
        $this->call(NextGenPopupAndGallerySeeder::class);

        $this->command?->info('Global NextGen Medical Science demo data seeded successfully.');
    }

    protected function seedEssentials($now)
    {
        if (DB::table('locales')->count() === 0) {
            DB::table('locales')->insert([
                ['id' => 1, 'lang_code' => 'en', 'name' => 'English', 'def' => 1, 'status' => 1],
                ['id' => 2, 'lang_code' => 'hi', 'name' => 'Hindi', 'def' => 0, 'status' => 1],
            ]);
        }

        if (DB::table('commission_settings')->count() === 0) {
            DB::table('commission_settings')->insert([
                'id' => 1,
                'rate' => '0',
                'type' => 'flat',
                'p_type' => 'p',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (DB::table('dashboard_settings')->count() === 0) {
            DB::table('dashboard_settings')->insert([
                'id' => 1,
                'lat_ord' => 1,
                'rct_str' => 1,
                'rct_pro' => 1,
                'rct_cust' => 1,
                'max_item_ord' => '5',
                'max_item_str' => '5',
                'max_item_pro' => '5',
                'max_item_cust' => '3',
                'fb_wid' => 1,
                'tw_wid' => 1,
                'fb_page_id' => null,
                'fb_page_token' => null,
                'tw_username' => null,
                'inst_username' => null,
                'insta_wid' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (DB::table('affilates')->count() === 0) {
            DB::table('affilates')->insert([
                'id' => 1,
                'code_limit' => 6,
                'about_system' => '<p>Affiliate system</p>',
                'enable_affilate' => 0,
                'refer_amount' => 0,
                'enable_purchase' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (DB::table('special_offer_widget')->count() === 0) {
            DB::table('special_offer_widget')->insert([
                'id' => 1,
                'slide_count' => '3',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // Ensure INR (currencies.id = 1) is the default storefront currency
        if (DB::table('currencies')->where('code', 'INR')->doesntExist()) {
            DB::table('currencies')->insert([
                'name' => 'Indian Rupee',
                'code' => 'INR',
                'symbol' => '₹',
                'format' => '1,0.00₹',
                'exchange_rate' => '0',
                'active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $inrId = DB::table('currencies')->where('code', 'INR')->value('id') ?: 1;

        DB::table('multi_currencies')->where('id', 1)->update([
            'currency_id' => $inrId,
            'currency_symbol' => 'fa fa-inr',
            'default_currency' => 1,
            'updated_at' => $now,
        ]);

        // Keep admin usable
        DB::table('users')->where('id', 1)->update([
            'name' => 'NextGen Admin',
            'email' => 'admin@nextgen.local',
            'role_id' => 'a',
            'status' => 1,
            'is_verified' => 1,
            'apply_vender' => '1',
            'updated_at' => $now,
        ]);

        // Reset password only if still using a known demo hash pattern is risky;
        // set a known local password so the site can be managed after seed.
        DB::table('users')->where('id', 1)->update([
            'password' => Hash::make('admin123'),
        ]);
    }

    protected function seedBranding($now)
    {
        DB::table('genrals')->where('id', 1)->update([
            'project_name' => 'Global NextGen Medical Science',
            'email' => 'info@gemsnext.in',
            'title' => 'Diagnostic & Medical Supplies | India',
            'copyright' => '© ' . date('Y') . ' Global NextGen Medical Science. All Rights Reserved.',
            'logo' => 'Global NextGen Medical Science_PNG.png',
            'fevicon' => 'fevicon.png',
            'address' => 'Second Floor, E-106, Sector-4 Rohini, Vijay Vihar Phase 2, Rajapur Kalan, New Delhi - 110085, India',
            'mobile' => '08047806576',
            'login' => 0,
            'guest_login' => '1',
            'status' => '1',
            'vendor_enable' => 0,
            'verify_status' => '1',
            'updated_at' => $now,
        ]);

        DB::table('seos')->where('id', 1)->update([
            'project_name' => 'Global NextGen Medical Science',
            'metadata_des' => 'Supplier of rapid test kits, diagnostic equipment, glucose meters, hematology analyzers and hospital consumables across India and export markets.',
            'metadata_key' => 'rapid test kit, dengue test, malaria test, HIV test, blood glucose meter, hematology analyzer, medical diagnostics India, Global NextGen Medical Science',
            'updated_at' => $now,
        ]);

        DB::table('footers')->where('id', 1)->update([
            'shiping' => json_encode(['en' => 'Pan-India & Export Shipping']),
            'mobile' => json_encode(['en' => '24×7 Support']),
            'return' => json_encode(['en' => 'Easy Replacement Support']),
            'money' => json_encode(['en' => 'Trusted Quality Assured']),
            'icon_section1' => 'fa-truck',
            'icon_section2' => 'fa-volume-control-phone',
            'icon_section3' => 'fa-refresh',
            'icon_section4' => 'fa-shield',
            'footer2' => json_encode(['en' => 'Customer Services']),
            'footer3' => json_encode(['en' => 'Our Policies']),
            'footer4' => json_encode(['en' => 'Quick Links']),
            'updated_at' => $now,
        ]);

        DB::table('socials')->delete();
        DB::table('socials')->insert([
            ['url' => 'https://www.facebook.com/', 'icon' => 'fa-facebook', 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
            ['url' => 'https://www.instagram.com/', 'icon' => 'fa-instagram', 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
            ['url' => 'https://www.linkedin.com/', 'icon' => 'fa-linkedin', 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
            ['url' => 'https://wa.me/918047806576', 'icon' => 'fa-whatsapp', 'status' => '1', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    protected function seedPages($now)
    {
        DB::table('footer_menus')->delete();
        DB::table('pages')->delete();

        DB::table('pages')->insert([
            [
                'id' => 1,
                'name' => json_encode(['en' => 'Privacy Policy']),
                'des' => json_encode(['en' => '<h3>Privacy Policy</h3><p>Global NextGen Medical Science respects your privacy. Personal information collected through this website (name, email, phone, order details) is used only to process enquiries, quotations and orders. We do not sell or rent your personal data to third parties. Data is stored securely and retained only as long as required for business or legal purposes.</p><p>For privacy requests email <strong>info@gemsnext.in</strong>.</p>']),
                'slug' => 'privacy-policy',
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => json_encode(['en' => 'Terms & Conditions']),
                'des' => json_encode(['en' => '<h3>Terms &amp; Conditions</h3><p>By using this website you agree to purchase medical / diagnostic products for authorised professional or institutional use where applicable. Product images and descriptions are indicative. Final pricing, GST and shipping are confirmed on quotation / invoice. Warranty and replacement are subject to manufacturer terms.</p><p>Governing law: India. Jurisdiction: New Delhi.</p>']),
                'slug' => 'terms-and-condition',
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'name' => json_encode(['en' => 'About Us']),
                'des' => json_encode(['en' => '<h3>About Global NextGen Medical Science</h3><p>Established in 2022, <strong>Global NextGen Medical Science</strong> (Globalnext Education Of Medical Science LLP) is a New Delhi based supplier of rapid test kits, diagnostic equipment, blood glucose systems, hematology analyzers and hospital consumables.</p><p>We serve hospitals, clinics, laboratories and institutional buyers across India, with exports to markets including Bangladesh, Nepal, UAE, Africa and more.</p><ul><li>GST: 07AAYFG1753E1Z6</li><li>Address: E-106, Sector-4 Rohini, New Delhi - 110085</li><li>Phone: 08047806576</li></ul>']),
                'slug' => 'about-us',
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 4,
                'name' => json_encode(['en' => 'Shipping & Delivery']),
                'des' => json_encode(['en' => '<h3>Shipping &amp; Delivery</h3><p>We dispatch across India via trusted courier partners. Export shipments are arranged as per destination country regulations for IVD / medical products. Delivery timelines depend on stock availability and destination.</p>']),
                'slug' => 'shipping-delivery',
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 5,
                'name' => json_encode(['en' => 'Return Policy']),
                'des' => json_encode(['en' => '<h3>Return / Replacement Policy</h3><p>Due to the nature of diagnostic and medical products, returns are accepted only for transit damage or manufacturing defects reported within 48 hours of delivery with unboxing proof. Cold-chain / opened kits are non-returnable unless defective.</p>']),
                'slug' => 'return-policy',
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('footer_menus')->insert([
            ['title' => json_encode(['en' => 'Privacy Policy']), 'link_by' => 'page', 'position' => '1', 'widget_postion' => 'footer_wid_3', 'page_id' => 1, 'url' => null, 'status' => 1],
            ['title' => json_encode(['en' => 'Terms & Conditions']), 'link_by' => 'page', 'position' => '2', 'widget_postion' => 'footer_wid_3', 'page_id' => 2, 'url' => null, 'status' => 1],
            ['title' => json_encode(['en' => 'Return Policy']), 'link_by' => 'page', 'position' => '3', 'widget_postion' => 'footer_wid_3', 'page_id' => 5, 'url' => null, 'status' => 1],
            ['title' => json_encode(['en' => 'About Us']), 'link_by' => 'page', 'position' => '1', 'widget_postion' => 'footer_wid_4', 'page_id' => 3, 'url' => null, 'status' => 1],
            ['title' => json_encode(['en' => 'Shipping & Delivery']), 'link_by' => 'page', 'position' => '2', 'widget_postion' => 'footer_wid_4', 'page_id' => 4, 'url' => null, 'status' => 1],
            ['title' => json_encode(['en' => 'Contact']), 'link_by' => 'url', 'position' => '3', 'widget_postion' => 'footer_wid_4', 'page_id' => null, 'url' => url('/contact-us'), 'status' => 1],
        ]);
    }

    protected function seedCatalog($now)
    {
        DB::table('simple_products')->delete();
        DB::table('menus')->delete();
        DB::table('category_sliders')->delete();
        DB::table('front_cats')->delete();
        DB::table('brands')->delete();
        DB::table('subcategories')->delete();
        DB::table('categories')->delete();
        DB::table('stores')->delete();

        $categories = [
            1 => ['title' => 'Rapid Test Kits', 'icon' => 'fa-medkit', 'image' => 'ng_cat_rapid.jpg', 'featured' => '1', 'pos' => 1, 'desc' => 'HIV, Dengue, Malaria, HCV and other rapid diagnostic kits.'],
            2 => ['title' => 'Diagnostics & Laboratory', 'icon' => 'fa-flask', 'image' => 'ng_cat_lab.jpg', 'featured' => '1', 'pos' => 2, 'desc' => 'ELISA kits, reagent packs and laboratory diagnostics.'],
            3 => ['title' => 'Diabetes Care', 'icon' => 'fa-heartbeat', 'image' => 'ng_cat_diabetes.jpg', 'featured' => '1', 'pos' => 3, 'desc' => 'Blood glucose meters and sugar test strips.'],
            4 => ['title' => 'Analyzers & Instruments', 'icon' => 'fa-desktop', 'image' => 'ng_cat_analyzer.jpg', 'featured' => '1', 'pos' => 4, 'desc' => 'Hematology and fluorescence analyzers for labs.'],
            5 => ['title' => 'Hospital Consumables', 'icon' => 'fa-hospital-o', 'image' => 'ng_cat_hospital.jpg', 'featured' => '0', 'pos' => 5, 'desc' => 'Gloves, VTM kits, blood grouping and consumables.'],
            6 => ['title' => 'Cardiology Equipment', 'icon' => 'fa-heart', 'image' => 'ng_cat_cardio.jpg', 'featured' => '0', 'pos' => 6, 'desc' => 'ECG and cardiac diagnostic equipment.'],
        ];

        foreach ($categories as $id => $c) {
            DB::table('categories')->insert([
                'id' => $id,
                'title' => json_encode(['en' => $c['title']]),
                'icon' => $c['icon'],
                'image' => $c['image'],
                'description' => json_encode(['en' => '<p>' . $c['desc'] . '</p>']),
                'position' => $c['pos'],
                'status' => '1',
                'featured' => $c['featured'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $subs = [
            [1, 'Infectious Disease Kits', 1],
            [2, 'Blood Grouping Kits', 1],
            [3, 'ELISA & Reagents', 2],
            [4, 'Glucose Meters & Strips', 3],
            [5, 'Lab Analyzers', 4],
            [6, 'Disposables', 5],
            [7, 'ECG & Cardiac', 6],
        ];

        foreach ($subs as [$id, $title, $parent]) {
            DB::table('subcategories')->insert([
                'id' => $id,
                'title' => json_encode(['en' => $title]),
                'icon' => 'fa-angle-right',
                'image' => null,
                'description' => json_encode(['en' => '<p>' . $title . '</p>']),
                'parent_cat' => $parent,
                'position' => $id,
                'status' => 1,
                'featured' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $brands = [
            [1, 'Abbott', '1606197753brand1.png'],
            [2, 'SD Biosensor', '1606197771brand3.png'],
            [3, 'J. Mitra', '1606197795brand5.png'],
            [4, 'Roche', '1606197814brand6.png'],
            [5, 'IMMY', '1606209428b-logo3.png'],
            [6, 'NextGen Diagnostics', '1756894743png'],
        ];

        foreach ($brands as [$id, $name, $image]) {
            DB::table('brands')->insert([
                'id' => $id,
                'category_id' => '["1","2","3","4","5","6"]',
                'name' => $name,
                'image' => $image,
                'status' => '1',
                'show_image' => '1',
                'is_requested' => 0,
                'brand_proof' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::table('stores')->insert([
            'id' => 1,
            'uuid' => (string) Str::uuid(),
            'user_id' => 1,
            'name' => 'Global NextGen Medical Science',
            'address' => 'E-106, Sector-4 Rohini, Vijay Vihar Phase 2, New Delhi - 110085',
            'phone' => '08047806576',
            'mobile' => '08047806576',
            'email' => 'info@gemsnext.in',
            'city_id' => null,
            'country_id' => 101,
            'state_id' => null,
            'pin_code' => '110085',
            'status' => '1',
            'verified_store' => '1',
            'website' => 'https://www.gemsnext.in',
            'store_logo' => 'Global NextGen Medical Science_PNG.png',
            'apply_vender' => '1',
            'rd' => '0',
            'featured' => '1',
            'description' => '<p>Official storefront of Global NextGen Medical Science — rapid tests, analyzers & hospital supplies.</p>',
            'created_at' => $now,
            'updated_at' => $now,
            'show_google_reviews' => 0,
        ]);

        // Copy logo into store folder if possible
        $logoSrc = public_path('images/genral/Global NextGen Medical Science_PNG.png');
        $storeDir = public_path('images/store');
        if (is_file($logoSrc) && is_dir($storeDir)) {
            @copy($logoSrc, $storeDir . '/Global NextGen Medical Science_PNG.png');
        }

        DB::table('front_cats')->insert([
            'id' => 1,
            'name' => '1,2,3,4,5,6',
            'status' => '1',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        DB::table('category_sliders')->insert([
            'id' => 1,
            'category_ids' => '["1","2","3"]',
            'pro_limit' => 12,
            'status' => 1,
        ]);

        DB::table('menus')->insert([
            [
                'title' => json_encode(['en' => 'Home']),
                'icon' => 'fa-home',
                'link_by' => 'url',
                'cat_id' => null,
                'page_id' => null,
                'url' => url('/'),
                'position' => 1,
                'show_cat_in_dropdown' => 0,
                'linked_parent' => null,
                'show_child_in_dropdown' => 0,
                'linked_child' => null,
                'bannerimage' => null,
                'img_link' => null,
                'menu_tag' => 0,
                'tag_bg' => null,
                'tag_color' => null,
                'tag_text' => json_encode(['en' => null]),
                'show_image' => 0,
                'status' => 1,
            ],
            [
                'title' => json_encode(['en' => 'Shop Categories']),
                'icon' => 'fa-th-large',
                'link_by' => 'cat',
                'cat_id' => 0,
                'page_id' => null,
                'url' => null,
                'position' => 2,
                'show_cat_in_dropdown' => 1,
                'linked_parent' => '["1","2","3","4","5","6"]',
                'show_child_in_dropdown' => 1,
                'linked_child' => '["1","2","3","4","5","6","7"]',
                'bannerimage' => null,
                'img_link' => null,
                'menu_tag' => 1,
                'tag_bg' => '#0d6efd',
                'tag_color' => '#ffffff',
                'tag_text' => json_encode(['en' => 'New']),
                'show_image' => 0,
                'status' => 1,
            ],
            [
                'title' => json_encode(['en' => 'Rapid Tests']),
                'icon' => 'fa-medkit',
                'link_by' => 'cat',
                'cat_id' => 1,
                'page_id' => null,
                'url' => null,
                'position' => 3,
                'show_cat_in_dropdown' => 0,
                'linked_parent' => null,
                'show_child_in_dropdown' => 0,
                'linked_child' => null,
                'bannerimage' => null,
                'img_link' => null,
                'menu_tag' => 1,
                'tag_bg' => '#dc3545',
                'tag_color' => '#ffffff',
                'tag_text' => json_encode(['en' => 'Popular']),
                'show_image' => 0,
                'status' => 1,
            ],
            [
                'title' => json_encode(['en' => 'About']),
                'icon' => 'fa-info-circle',
                'link_by' => 'page',
                'cat_id' => null,
                'page_id' => 3,
                'url' => null,
                'position' => 4,
                'show_cat_in_dropdown' => 0,
                'linked_parent' => null,
                'show_child_in_dropdown' => 0,
                'linked_child' => null,
                'bannerimage' => null,
                'img_link' => null,
                'menu_tag' => 0,
                'tag_bg' => null,
                'tag_color' => null,
                'tag_text' => json_encode(['en' => null]),
                'show_image' => 0,
                'status' => 1,
            ],
        ]);
    }

    protected function seedStorefront($now)
    {
        DB::table('sliders')->delete();
        DB::table('advs')->delete();
        DB::table('testimonials')->delete();

        DB::table('sliders')->insert([
            [
                'link_by' => 'none',
                'category_id' => null,
                'child' => null,
                'grand_id' => null,
                'topheading' => json_encode(['en' => 'Global NextGen Medical Science']),
                'heading' => json_encode(['en' => 'Trusted Diagnostics for India']),
                'buttonname' => json_encode(['en' => 'Shop Now']),
                'btntextcolor' => '#ffffff',
                'btnbgcolor' => '#0d6efd',
                'moredesc' => json_encode(['en' => 'Rapid kits • Analyzers • Hospital supplies']),
                'moredesccolor' => '#ffffff',
                'image' => 'ng_slide_1.jpg',
                'url' => null,
                'headingtextcolor' => '#ffffff',
                'subheadingcolor' => '#e8f1ff',
                'product_id' => null,
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
                'short_description' => json_encode(['en' => 'Quality IVD solutions for hospitals & labs']),
                'short_description_color' => '#ffffff',
                'call_support_status' => '1',
                'call_title' => 'Call Us',
                'call_title_color' => '#ffffff',
                'call_no' => '08047806576',
                'call_no_color' => '#ffffff',
                'call_icon_color' => '#ffffff',
            ],
            [
                'link_by' => 'cat',
                'category_id' => 1,
                'child' => null,
                'grand_id' => null,
                'topheading' => json_encode(['en' => 'Rapid Test Kits']),
                'heading' => json_encode(['en' => 'HIV • Dengue • Malaria']),
                'buttonname' => json_encode(['en' => 'Browse Kits']),
                'btntextcolor' => '#ffffff',
                'btnbgcolor' => '#198754',
                'moredesc' => json_encode(['en' => 'Fast, reliable point-of-care testing']),
                'moredesccolor' => '#ffffff',
                'image' => 'ng_slide_2.jpg',
                'url' => null,
                'headingtextcolor' => '#ffffff',
                'subheadingcolor' => '#d1e7dd',
                'product_id' => null,
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
                'short_description' => json_encode(['en' => 'Institutional & retail ready packs']),
                'short_description_color' => '#ffffff',
                'call_support_status' => '0',
                'call_title' => null,
                'call_title_color' => null,
                'call_no' => null,
                'call_no_color' => null,
                'call_icon_color' => null,
            ],
            [
                'link_by' => 'cat',
                'category_id' => 4,
                'child' => null,
                'grand_id' => null,
                'topheading' => json_encode(['en' => 'Lab Instruments']),
                'heading' => json_encode(['en' => 'Analyzers Built for Accuracy']),
                'buttonname' => json_encode(['en' => 'View Analyzers']),
                'btntextcolor' => '#212529',
                'btnbgcolor' => '#ffc107',
                'moredesc' => json_encode(['en' => 'Hematology & fluorescence systems']),
                'moredesccolor' => '#ffffff',
                'image' => 'ng_slide_3.jpg',
                'url' => null,
                'headingtextcolor' => '#ffffff',
                'subheadingcolor' => '#f8f9fa',
                'product_id' => null,
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
                'short_description' => json_encode(['en' => 'Support & spare parts available']),
                'short_description_color' => '#ffffff',
                'call_support_status' => '0',
                'call_title' => null,
                'call_title_color' => null,
                'call_no' => null,
                'call_no_color' => null,
                'call_icon_color' => null,
            ],
        ]);

        DB::table('advs')->insert([
            [
                'layout' => 'Three Image Layout',
                'position' => 'abovenewproduct',
                'status' => 1,
                'image1' => 'ng_banner_1.jpg',
                'image2' => 'ng_banner_2.jpg',
                'image3' => 'ng_banner_3.jpg',
                'url1' => null,
                'url2' => null,
                'url3' => null,
                'pro_id1' => null,
                'pro_id2' => null,
                'pro_id3' => null,
                'cat_id1' => 1,
                'cat_id2' => 3,
                'cat_id3' => 2,
                'heading1' => 'Rapid Kits',
                'sub_heading1' => 'Infectious disease',
                'heading2' => 'Diabetes Care',
                'sub_heading2' => 'Meters & strips',
                'heading3' => 'Lab Diagnostics',
                'sub_heading3' => 'ELISA & reagents',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'layout' => 'Single image layout',
                'position' => 'abovefeaturedproduct',
                'status' => 1,
                'image1' => 'ng_banner_1.jpg',
                'image2' => null,
                'image3' => null,
                'url1' => null,
                'url2' => null,
                'url3' => null,
                'pro_id1' => null,
                'pro_id2' => null,
                'pro_id3' => null,
                'cat_id1' => 4,
                'cat_id2' => null,
                'cat_id3' => null,
                'heading1' => 'Upgrade Your Lab',
                'sub_heading1' => 'Analyzers & instruments',
                'heading2' => null,
                'sub_heading2' => null,
                'heading3' => null,
                'sub_heading3' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('testimonials')->insert([
            [
                'name' => json_encode(['en' => 'Dr. Ananya Sharma']),
                'des' => json_encode(['en' => '<p>Reliable supply of dengue and malaria kits for our clinic network. Packaging and documentation were always complete.</p>']),
                'post' => json_encode(['en' => 'Clinic Director, Delhi']),
                'rating' => '5',
                'image' => 'ng_user_1.jpg',
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => json_encode(['en' => 'Rajesh Mehta']),
                'des' => json_encode(['en' => '<p>Good pricing on glucose meters and quick dispatch to our diagnostic centre in Noida.</p>']),
                'post' => json_encode(['en' => 'Lab Manager']),
                'rating' => '5',
                'image' => 'ng_user_2.jpg',
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => json_encode(['en' => 'Priya Nair']),
                'des' => json_encode(['en' => '<p>Professional team and consistent stock of rapid HIV / HCV kits for institutional orders.</p>']),
                'post' => json_encode(['en' => 'Procurement Head']),
                'rating' => '4',
                'image' => 'ng_user_3.jpg',
                'status' => '1',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    protected function seedProducts($now)
    {
        $products = [
            [
                'name' => 'Bioline Malaria Ag P.f/P.v',
                'slug' => 'bioline-malaria-ag-pf-pv',
                'cat' => 1, 'sub' => 1, 'brand' => 2,
                'price' => 100, 'offer' => 89,
                'thumb' => 'IMG-20251008-WA0010.jpg',
                'tags' => 'malaria,rapid test,bioline,pf,pv',
                'sku' => 'NG-MAL-001',
                'detail' => '<p>Rapid immunochromatographic test for detection of Plasmodium falciparum and P. vivax antigens in whole blood. Suitable for point-of-care screening.</p>',
                'features' => '<ul><li>Detects Pf / Pv antigens</li><li>Whole blood sample</li><li>Results in minutes</li><li>Ideal for clinics &amp; camps</li></ul>',
            ],
            [
                'name' => 'Dengue Early ELISA',
                'slug' => 'dengue-early-elisa',
                'cat' => 2, 'sub' => 3, 'brand' => 3,
                'price' => 120, 'offer' => 105,
                'thumb' => 'IMG-20251008-WA0012.jpg',
                'tags' => 'dengue,elisa,ns1,lab',
                'sku' => 'NG-DEN-ELISA',
                'detail' => '<p>Early detection ELISA kit for dengue NS1 antigen. Designed for hospital and diagnostic laboratory workflows.</p>',
                'features' => '<ul><li>NS1 early detection</li><li>Lab / ELISA format</li><li>High sensitivity</li></ul>',
            ],
            [
                'name' => 'Bioline HIV 1/2 3.0',
                'slug' => 'bioline-hiv-1-2-3-0',
                'cat' => 1, 'sub' => 1, 'brand' => 2,
                'price' => 80, 'offer' => 72,
                'thumb' => 'IMG-20251008-WA0013.jpg',
                'tags' => 'hiv,rapid test,bioline',
                'sku' => 'NG-HIV-BL',
                'detail' => '<p>3rd generation rapid test for HIV-1/2 antibodies. Widely used in screening programmes and clinical settings.</p>',
                'features' => '<ul><li>HIV-1 / HIV-2</li><li>Rapid cassette format</li><li>Easy visual read</li></ul>',
            ],
            [
                'name' => 'HIV Early Detect',
                'slug' => 'hiv-early-detect',
                'cat' => 1, 'sub' => 1, 'brand' => 1,
                'price' => 95, 'offer' => 88,
                'thumb' => 'IMG-20251008-WA0015.jpg',
                'tags' => 'hiv,early detect,abbott',
                'sku' => 'NG-HIV-ED',
                'detail' => '<p>Early detection HIV rapid test kit for professional use. Supports timely clinical decision making.</p>',
                'features' => '<ul><li>Early window detection support</li><li>Professional IVD use</li><li>Pack suitable for institutions</li></ul>',
            ],
            [
                'name' => 'TB Ag MPT64',
                'slug' => 'tb-ag-mpt64',
                'cat' => 1, 'sub' => 1, 'brand' => 2,
                'price' => 120, 'offer' => 110,
                'thumb' => 'IMG-20251008-WA0016.jpg',
                'tags' => 'tb,mpt64,tuberculosis,rapid',
                'sku' => 'NG-TB-MPT64',
                'detail' => '<p>Rapid antigen test for Mycobacterium tuberculosis MPT64 identification from culture isolates.</p>',
                'features' => '<ul><li>MPT64 antigen</li><li>Culture confirmation aid</li><li>Fast turnaround</li></ul>',
            ],
            [
                'name' => 'Cryptococcal Antigen IMMY CrAg',
                'slug' => 'cryptococcal-antigen-immy-crag',
                'cat' => 1, 'sub' => 1, 'brand' => 5,
                'price' => 425, 'offer' => 399,
                'thumb' => 'crag-fia.jpg',
                'tags' => 'crag,cryptococcal,immy,lfa',
                'sku' => 'NG-CRAG-IMMY',
                'detail' => '<p>IMMY Cryptococcal Antigen LFA for detection of cryptococcal antigen. Trusted by hospitals for meningitis workups.</p>',
                'features' => '<ul><li>Lateral flow assay</li><li>Serum / CSF compatible (as per IFU)</li><li>Hospital grade</li></ul>',
            ],
            [
                'name' => 'Blood Glucose Meter Kit',
                'slug' => 'blood-glucose-meter-kit',
                'cat' => 3, 'sub' => 4, 'brand' => 6,
                'price' => 1499, 'offer' => 1299,
                'thumb' => 'IMG-20251008-WA0017.jpg',
                'tags' => 'glucose,diabetes,meter,strips',
                'sku' => 'NG-GLU-METER',
                'detail' => '<p>Blood glucose monitoring system for clinics and home care programmes. Compatible strips available separately.</p>',
                'features' => '<ul><li>Fast reading</li><li>Compact design</li><li>Ideal for diabetes care desks</li></ul>',
            ],
            [
                'name' => 'Sugar Test Strips (50s)',
                'slug' => 'sugar-test-strips-50s',
                'cat' => 3, 'sub' => 4, 'brand' => 6,
                'price' => 699, 'offer' => 599,
                'thumb' => 'IMG-20251008-WA0019.jpg',
                'tags' => 'glucose strips,diabetes,50 tests',
                'sku' => 'NG-GLU-STRIP50',
                'detail' => '<p>Pack of 50 blood glucose test strips for compatible meters. Store in cool dry place.</p>',
                'features' => '<ul><li>50 tests pack</li><li>Sealed vial</li><li>Clinic / pharmacy ready</li></ul>',
            ],
            [
                'name' => 'SD Biosensor Standard F200 Analyzer',
                'slug' => 'sd-biosensor-standard-f200',
                'cat' => 4, 'sub' => 5, 'brand' => 2,
                'price' => 65000, 'offer' => 62000,
                'thumb' => 'IMG-20251008-WA0020.jpg',
                'tags' => 'analyzer,sd biosensor,f200,fluorescence',
                'sku' => 'NG-F200',
                'detail' => '<p>Fluorescence immunoassay analyzer with broad assay menu for hormones and infectious markers. Suitable for medium labs.</p>',
                'features' => '<ul><li>Up to ~50 tests/hour</li><li>Fluorescence technology</li><li>Hormone &amp; infectious menu</li></ul>',
            ],
            [
                'name' => '12-Channel ECG Machine',
                'slug' => '12-channel-ecg-machine',
                'cat' => 6, 'sub' => 7, 'brand' => 6,
                'price' => 28500, 'offer' => 26900,
                'thumb' => 'ecg-12c-360x432.jpg',
                'tags' => 'ecg,cardiology,12 channel',
                'sku' => 'NG-ECG-12C',
                'detail' => '<p>12-channel ECG system for hospitals and diagnostic centres. Clear traces with standard lead configuration.</p>',
                'features' => '<ul><li>12-channel recording</li><li>Hospital / clinic use</li><li>Portable form factor</li></ul>',
            ],
            [
                'name' => 'HCV Tri-Dot Test Kit',
                'slug' => 'hcv-tri-dot-test-kit',
                'cat' => 1, 'sub' => 1, 'brand' => 3,
                'price' => 52, 'offer' => 45,
                'thumb' => 'IMG-20251008-WA0021.jpg',
                'tags' => 'hcv,hepatitis c,tri-dot,j mitra',
                'sku' => 'NG-HCV-TD',
                'detail' => '<p>J. Mitra HCV Tri-Dot rapid test for qualitative detection of antibodies to Hepatitis C virus.</p>',
                'features' => '<ul><li>Dot immunoassay</li><li>Easy interpretation</li><li>Lab / blood bank aid</li></ul>',
            ],
            [
                'name' => 'Blood Grouping Anti-A/B Kit',
                'slug' => 'blood-grouping-anti-ab-kit',
                'cat' => 5, 'sub' => 2, 'brand' => 6,
                'price' => 480, 'offer' => 430,
                'thumb' => 'IMG-20251008-WA0022.jpg',
                'tags' => 'blood group,anti-a,anti-b,eryscreen',
                'sku' => 'NG-BG-AB',
                'detail' => '<p>Blood grouping reagents for slide and tube methods. Suitable for blood banks and pathology labs.</p>',
                'features' => '<ul><li>Slide &amp; tube methods</li><li>Clear agglutination</li><li>Lab essential</li></ul>',
            ],
        ];

        foreach ($products as $i => $p) {
            $taxRate = 12; // typical GST for many IVD items (demo)
            $actual = (float) $p['price'];
            $offerActual = (float) $p['offer'];
            $price = round($actual + ($actual * $taxRate / 100), 2);
            $offer = round($offerActual + ($offerActual * $taxRate / 100), 2);
            $thumb = $p['thumb'];

            DB::table('simple_products')->insert([
                'product_name' => json_encode(['en' => $p['name']]),
                'slug' => $p['slug'],
                'product_detail' => json_encode(['en' => $p['detail']]),
                'category_id' => $p['cat'],
                'subcategory_id' => $p['sub'],
                'child_id' => null,
                'product_tags' => $p['tags'],
                'price' => $price,
                'offer_price' => $offer,
                'tax' => $taxRate,
                'tax_rate' => $taxRate,
                'tax_name' => 'GST',
                'thumbnail' => $thumb,
                'hover_thumbnail' => $thumb,
                'product_file' => '',
                'status' => 1,
                'stock' => 1,
                'qty' => 100,
                'min_order_qty' => 1,
                'max_order_qty' => 50,
                'store_id' => 1,
                'brand_id' => $p['brand'],
                'actual_offer_price' => $offerActual,
                'actual_selling_price' => $actual,
                'commission_rate' => 0,
                'free_shipping' => 1,
                'featured' => 1,
                'cancel_avbl' => 1,
                'cod_avbl' => 1,
                'return_avbl' => 0,
                'policy_id' => null,
                'type' => 'simple_product',
                'key_features' => json_encode(['en' => $p['features']]),
                'model_no' => $p['sku'],
                'sku' => $p['sku'],
                'hsin' => '30021500',
                'sale_tag' => $i < 4 ? json_encode(['en' => 'Featured']) : null,
                'sale_tag_color' => '#0d6efd',
                'sale_tag_text_color' => '#ffffff',
                'pre_order' => 0,
                'weight' => '0.5',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
