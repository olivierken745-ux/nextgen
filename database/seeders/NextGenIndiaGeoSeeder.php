<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Minimal India geo for register / checkout / store address.
 * Safe to re-run (upserts by id).
 */
class NextGenIndiaGeoSeeder extends Seeder
{
    public function run()
    {
        // India
        DB::table('allcountry')->updateOrInsert(
            ['id' => 101],
            [
                'iso' => 'IN',
                'name' => 'INDIA',
                'nicename' => 'India',
                'iso3' => 'IND',
                'numcode' => 356,
                'phonecode' => 91,
            ]
        );

        // Used by checkout country join (allcountry.iso3 = countries.country)
        DB::table('countries')->updateOrInsert(
            ['country' => 'IND'],
            [
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $states = [
            [1, 'Andaman and Nicobar Islands'],
            [2, 'Andhra Pradesh'],
            [3, 'Arunachal Pradesh'],
            [4, 'Assam'],
            [5, 'Bihar'],
            [6, 'Chandigarh'],
            [7, 'Chhattisgarh'],
            [8, 'Dadra and Nagar Haveli'],
            [9, 'Daman and Diu'],
            [10, 'Delhi'],
            [11, 'Goa'],
            [12, 'Gujarat'],
            [13, 'Haryana'],
            [14, 'Himachal Pradesh'],
            [15, 'Jammu and Kashmir'],
            [16, 'Jharkhand'],
            [17, 'Karnataka'],
            [18, 'Kerala'],
            [19, 'Lakshadweep'],
            [20, 'Madhya Pradesh'],
            [21, 'Maharashtra'],
            [22, 'Manipur'],
            [23, 'Meghalaya'],
            [24, 'Mizoram'],
            [25, 'Nagaland'],
            [26, 'Odisha'],
            [27, 'Puducherry'],
            [28, 'Punjab'],
            [29, 'Rajasthan'],
            [30, 'Sikkim'],
            [31, 'Tamil Nadu'],
            [32, 'Telangana'],
            [33, 'Tripura'],
            [34, 'Uttar Pradesh'],
            [35, 'Uttarakhand'],
            [36, 'West Bengal'],
        ];

        foreach ($states as [$id, $name]) {
            DB::table('allstates')->updateOrInsert(
                ['id' => $id],
                ['name' => $name, 'country_id' => 101]
            );
        }

        // Major cities (ids match original Allcities seeder where known)
        $cities = [
            [706, 'Delhi', 10, '110001'],
            [707, 'New Delhi', 10, '110001'],
            [10001, 'Rohini', 10, '110085'],
            [10002, 'Dwarka', 10, '110075'],
            [10003, 'Mumbai', 21, '400001'],
            [10004, 'Pune', 21, '411001'],
            [10005, 'Nagpur', 21, '440001'],
            [10006, 'Bengaluru', 17, '560001'],
            [10007, 'Mysuru', 17, '570001'],
            [10008, 'Hyderabad', 32, '500001'],
            [10009, 'Chennai', 31, '600001'],
            [10010, 'Coimbatore', 31, '641001'],
            [10011, 'Kolkata', 36, '700001'],
            [10012, 'Ahmedabad', 12, '380001'],
            [10013, 'Surat', 12, '395001'],
            [10014, 'Jaipur', 29, '302001'],
            [10015, 'Lucknow', 34, '226001'],
            [10016, 'Kanpur', 34, '208001'],
            [10017, 'Chandigarh', 6, '160001'],
            [10018, 'Gurugram', 13, '122001'],
            [10019, 'Noida', 34, '201301'],
            [10020, 'Patna', 5, '800001'],
            [10021, 'Bhopal', 20, '462001'],
            [10022, 'Indore', 20, '452001'],
            [10023, 'Kochi', 18, '682001'],
            [10024, 'Thiruvananthapuram', 18, '695001'],
            [10025, 'Guwahati', 4, '781001'],
            [10026, 'Bhubaneswar', 26, '751001'],
            [10027, 'Visakhapatnam', 2, '530001'],
            [10028, 'Ranchi', 16, '834001'],
        ];

        foreach ($cities as [$id, $name, $stateId, $pincode]) {
            DB::table('allcities')->updateOrInsert(
                ['id' => $id],
                [
                    'name' => $name,
                    'state_id' => $stateId,
                    'pincode' => $pincode,
                    'updated_at' => now(),
                ]
            );
        }

        // Point demo store at Delhi / New Delhi
        DB::table('stores')->where('id', 1)->update([
            'country_id' => 101,
            'state_id' => 10,
            'city_id' => 707,
            'updated_at' => now(),
        ]);

        // Register EULA modal content
        DB::table('terms_settings')->updateOrInsert(
            ['key' => 'user-register-term'],
            [
                'title' => 'Terms and Conditions',
                'description' => '<p>By creating an account on Global NextGen Medical Science you agree to our terms of use, privacy policy, and applicable Indian laws. Product information is for medical / diagnostic supply use as described on each listing. For support contact our customer care team.</p>',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Footer Contact link was absolute localhost — make it relative
        DB::table('footer_menus')
            ->where('id', 6)
            ->update([
                'url' => '/contact-us',
            ]);

        // Align page slug used by footer copyright link
        $pageUpdate = ['slug' => 'terms-conditions'];
        if (\Illuminate\Support\Facades\Schema::hasColumn('pages', 'updated_at')) {
            $pageUpdate['updated_at'] = now();
        }
        DB::table('pages')
            ->where('slug', 'terms-and-condition')
            ->update($pageUpdate);
    }
}
