<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * UAE emirates + major cities for store/checkout cascade.
 * Uses theme country_id 229 and state ids 3796–3803.
 * Safe to re-run.
 */
class NextGenUaeGeoSeeder extends Seeder
{
    public function run()
    {
        DB::table('allcountry')->updateOrInsert(
            ['id' => 229],
            [
                'iso' => 'AE',
                'name' => 'UNITED ARAB EMIRATES',
                'nicename' => 'United Arab Emirates',
                'iso3' => 'ARE',
                'numcode' => 784,
                'phonecode' => 971,
            ]
        );

        DB::table('countries')->updateOrInsert(
            ['country' => 'ARE'],
            [
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Remove accidental custom state ids if previously seeded (collide with other countries)
        DB::table('allcities')->whereIn('state_id', [401, 402, 403, 404, 405, 406, 407])->delete();
        DB::table('allstates')->whereIn('id', [401, 402, 403, 404, 405, 406, 407])->where('country_id', 229)->delete();

        $states = [
            3796 => 'Abu Dhabi',
            3797 => 'Ajman',
            3798 => 'Dubai',
            3799 => 'Ras Al Khaimah',
            3800 => 'Sharjah',
            3802 => 'Umm Al Quwain',
            3803 => 'Fujairah',
        ];

        foreach ($states as $id => $name) {
            DB::table('allstates')->updateOrInsert(
                ['id' => $id],
                ['name' => $name, 'country_id' => 229]
            );
        }

        $cities = [
            // Abu Dhabi (3796)
            [50001, 'Abu Dhabi City', 3796],
            [50002, 'Al Ain', 3796],
            [50003, 'Madinat Zayed', 3796],
            [50004, 'Ruwais', 3796],
            [50005, 'Liwa', 3796],
            [50006, 'Ghayathi', 3796],
            [50007, 'Al Dhafra', 3796],
            [50008, 'Khalifa City', 3796],
            [50009, 'Mohammed Bin Zayed City', 3796],
            [50010, 'Mussafah', 3796],
            [50011, 'Yas Island', 3796],
            [50012, 'Saadiyat Island', 3796],
            [50013, 'Al Raha', 3796],
            [50014, 'Bani Yas', 3796],
            [50015, 'Al Shamkha', 3796],
            [50016, 'Al Bahya', 3796],
            [50017, 'Al Wathba', 3796],
            [50018, 'Al Maqta', 3796],
            [50019, 'Al Reef', 3796],
            [50020, 'Al Falah', 3796],

            // Ajman (3797)
            [50031, 'Ajman City', 3797],
            [50032, 'Al Nuaimiya', 3797],
            [50033, 'Al Rashidiya', 3797],
            [50034, 'Al Jurf', 3797],
            [50035, 'Al Rawda', 3797],
            [50036, 'Al Mowaihat', 3797],
            [50037, 'Al Bustan', 3797],
            [50038, 'Masfout', 3797],
            [50039, 'Manama', 3797],
            [50040, 'Al Hamidiya', 3797],

            // Dubai (3798)
            [50051, 'Dubai City', 3798],
            [50052, 'Deira', 3798],
            [50053, 'Bur Dubai', 3798],
            [50054, 'Jebel Ali', 3798],
            [50055, 'Al Quoz', 3798],
            [50056, 'Al Qusais', 3798],
            [50057, 'Al Nahda', 3798],
            [50058, 'Al Karama', 3798],
            [50059, 'Satwa', 3798],
            [50060, 'Jumeirah', 3798],
            [50061, 'Umm Suqeim', 3798],
            [50062, 'Al Barsha', 3798],
            [50063, 'Dubai Marina', 3798],
            [50064, 'JBR', 3798],
            [50065, 'Business Bay', 3798],
            [50066, 'Downtown Dubai', 3798],
            [50067, 'DIFC', 3798],
            [50068, 'Internet City', 3798],
            [50069, 'Media City', 3798],
            [50070, 'Knowledge Village', 3798],
            [50071, 'Silicon Oasis', 3798],
            [50072, 'International City', 3798],
            [50073, 'Mirdif', 3798],
            [50074, 'Al Warqa', 3798],
            [50075, 'Festival City', 3798],
            [50076, 'Al Garhoud', 3798],
            [50077, 'Oud Metha', 3798],
            [50078, 'Al Jaddaf', 3798],
            [50079, 'Healthcare City', 3798],
            [50080, 'Motor City', 3798],
            [50081, 'Sports City', 3798],
            [50082, 'Arabian Ranches', 3798],
            [50083, 'Dubai Hills', 3798],
            [50084, 'Al Furjan', 3798],
            [50085, 'Discovery Gardens', 3798],
            [50086, 'JLT', 3798],
            [50087, 'Palm Jumeirah', 3798],
            [50088, 'Al Sufouh', 3798],
            [50089, 'Al Mizhar', 3798],
            [50090, 'Hattaa', 3798],

            // Ras Al Khaimah (3799)
            [50101, 'Ras Al Khaimah City', 3799],
            [50102, 'Al Nakheel', 3799],
            [50103, 'Al Hamra', 3799],
            [50104, 'Al Marjan Island', 3799],
            [50105, 'Mina Al Arab', 3799],
            [50106, 'Khuzam', 3799],
            [50107, 'Digdaga', 3799],
            [50108, 'Al Jazirah Al Hamra', 3799],
            [50109, 'Rams', 3799],
            [50110, 'Shaam', 3799],
            [50111, 'Ghalilah', 3799],
            [50112, 'Khatt', 3799],
            [50113, 'Masafi', 3799],
            [50114, 'Al Dhait', 3799],

            // Sharjah (3800)
            [50121, 'Sharjah City', 3800],
            [50122, 'Al Majaz', 3800],
            [50123, 'Al Qasimia', 3800],
            [50124, 'Al Nahda Sharjah', 3800],
            [50125, 'Al Taawun', 3800],
            [50126, 'Al Khan', 3800],
            [50127, 'Al Mamzar', 3800],
            [50128, 'Muwaileh', 3800],
            [50129, 'University City', 3800],
            [50130, 'Al Rolla', 3800],
            [50131, 'Al Jubail', 3800],
            [50132, 'Al Ghubaiba', 3800],
            [50133, 'Al Yarmook', 3800],
            [50134, 'Industrial Area', 3800],
            [50135, 'Al Dhaid', 3800],
            [50136, 'Khor Fakkan', 3800],
            [50137, 'Kalba', 3800],
            [50138, 'Dibba Al Hisn', 3800],
            [50139, 'Mleiha', 3800],
            [50140, 'Al Madam', 3800],

            // Umm Al Quwain (3802)
            [50151, 'Umm Al Quwain City', 3802],
            [50152, 'Al Raas', 3802],
            [50153, 'Al Ramlah', 3802],
            [50154, 'Falaj Al Mualla', 3802],
            [50155, 'Old Town UAQ', 3802],
            [50156, 'Al Salamah', 3802],
            [50157, 'Green Belt', 3802],
            [50158, 'Emirates Modern Industrial', 3802],

            // Fujairah (3803)
            [50161, 'Fujairah City', 3803],
            [50162, 'Dibba Al Fujairah', 3803],
            [50163, 'Mirbah', 3803],
            [50164, 'Qidfa', 3803],
            [50165, 'Sakamkam', 3803],
            [50166, 'Al Faseel', 3803],
            [50167, 'Al Hail', 3803],
            [50168, 'Al Gurfa', 3803],
            [50169, 'Masafi Fujairah', 3803],
            [50170, 'Tawian', 3803],
            [50171, 'Port of Fujairah', 3803],
            [50172, 'Al Bithnah', 3803],
        ];

        foreach ($cities as [$id, $name, $stateId]) {
            DB::table('allcities')->updateOrInsert(
                ['id' => $id],
                [
                    'name' => $name,
                    'state_id' => $stateId,
                    'pincode' => '00000',
                    'updated_at' => now(),
                ]
            );
        }
    }
}
