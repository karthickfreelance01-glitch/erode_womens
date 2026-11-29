<?php

namespace Database\Seeders;

use App\Models\SeoSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin login – change the password after first login (Admin → Profile)
        User::firstOrCreate(
            ['email' => 'admin@erodewomenshealth.com'],
            ['name' => 'Admin', 'password' => Hash::make('Admin@123')]
        );

        $name = config('site.name');

        $pages = [
            'home' => [
                'page_name'        => 'Home',
                'meta_title'       => "{$name} | Women De-Addiction & Rehabilitation Centre in Erode",
                'meta_description' => "Women-only de-addiction, rehabilitation and psychiatric care centre in Veerappanchatram, Erode. 24×7 care, counselling, yoga and a safe, private facility. Call +91 94433 85738.",
                'meta_keywords'    => 'women de-addiction centre Erode, women rehabilitation centre Erode, de addiction centre for women Tamil Nadu, psychiatric care women Erode, மகளிர் மறுவாழ்வு மையம் ஈரோடு',
            ],
            'about' => [
                'page_name'        => 'About Us',
                'meta_title'       => "About Us | {$name}, Erode",
                'meta_description' => "Since 2021, Erode Women's Health Life Foundation has offered licensed, compassionate de-addiction and psychiatric care exclusively for women in Erode.",
                'meta_keywords'    => 'about Erode Womens Health Life Foundation, women rehab Erode, licensed de-addiction centre Tamil Nadu',
            ],
            'services' => [
                'page_name'        => 'Services',
                'meta_title'       => "Our Services | De-Addiction, Rehabilitation & Psychiatric Care for Women",
                'meta_description' => 'De-addiction treatment, residential rehabilitation, psychiatric care and individual & family counselling for women in Erode.',
                'meta_keywords'    => 'de-addiction treatment women, rehabilitation for women, psychiatric care, family counselling Erode',
            ],
            'gallery' => [
                'page_name'        => 'Gallery',
                'meta_title'       => "Gallery – Our Women's Rehabilitation Facility in Erode",
                'meta_description' => 'See our clean, safe and peaceful women-only rehabilitation facility in Veerappanchatram, Erode.',
                'meta_keywords'    => 'women rehab facility Erode, de-addiction centre photos Erode',
            ],
            'contact' => [
                'page_name'        => 'Contact Us',
                'meta_title'       => "Contact Us | {$name} – Veerappanchatram, Erode",
                'meta_description' => 'Call +91 94433 85738 or visit 20/3, Kaliyappa Street, Veerappanchatram, Erode 638004. Confidential enquiries welcome 24×7.',
                'meta_keywords'    => 'contact women de-addiction centre Erode, Veerappanchatram rehab phone number',
            ],
        ];

        foreach (config('site.services') as $slug => $s) {
            $pages['service.' . $slug] = [
                'page_name'        => 'Service – ' . $s['title'],
                'meta_title'       => $s['title'] . ' for Women in Erode | EWHLF',
                'meta_description' => $s['short'],
                'meta_keywords'    => strtolower($s['title']) . ' for women Erode, ' . strtolower($s['title']) . ' Tamil Nadu',
            ];
        }

        foreach ($pages as $key => $data) {
            SeoSetting::firstOrCreate(['page_key' => $key], $data + ['robots' => 'index, follow']);
        }
    }
}
