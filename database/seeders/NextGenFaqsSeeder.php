<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Site FAQs for /faq (Admin → FAQ). Safe to re-run (upsert by id).
 */
class NextGenFaqsSeeder extends Seeder
{
    public function run()
    {
        $faqs = [
            1 => [
                'que' => 'What products does Global NextGen Medical Sciences supply?',
                'ans' => 'We supply rapid diagnostic test kits, laboratory analyzers, diabetes care products, hematology consumables, and related hospital/lab supplies for clinics, hospitals, and diagnostic centres across India.',
            ],
            2 => [
                'que' => 'Do you deliver across India?',
                'ans' => 'Yes. We ship across India. Delivery timelines depend on your location and product availability. You can track your order from your account after checkout.',
            ],
            3 => [
                'que' => 'How can I place an order?',
                'ans' => 'Browse the Shop, add products to your cart, then complete checkout with your shipping address and preferred payment method (including COD where available). For bulk or institutional orders, contact our support team.',
            ],
            4 => [
                'que' => 'What is your return or replacement policy?',
                'ans' => 'Eligible products may be replaced if they arrive damaged or incorrect, subject to our Return Policy. Please report issues promptly with order details and photos so we can assist quickly.',
            ],
            5 => [
                'que' => 'How do I contact customer support?',
                'ans' => 'Use the Contact Us page, call the number listed on the website, or email our support team. We are available to help with product queries, orders, and delivery support.',
            ],
        ];

        foreach ($faqs as $id => $row) {
            DB::table('faqs')->updateOrInsert(
                ['id' => $id],
                [
                    'que' => json_encode(['en' => $row['que']], JSON_UNESCAPED_UNICODE),
                    'ans' => json_encode(['en' => $row['ans']], JSON_UNESCAPED_UNICODE),
                    'status' => '1',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
