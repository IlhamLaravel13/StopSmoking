<?php

namespace Database\Seeders;

use App\Models\Image;
use Illuminate\Database\Seeder;

class ImageSeeder extends Seeder
{
    public function run(): void
    {
        Image::create([
            'title' => 'Paru-Paru Sehat vs Rusak',
            'category' => 'dampak_merokok',
            'description' => 'Perbandingan paru-paru sehat dengan paru-paru perokok',
            'image_path' => 'images/paru-sehat-vs-rusak.jpg',
            'is_active' => true,
        ]);

        Image::create([
            'title' => 'Kanker Paru Akibat Rokok',
            'category' => 'penyakit',
            'description' => 'Ilustrasi kanker paru-paru yang disebabkan oleh rokok',
            'image_path' => 'images/kanker-paru-akibat-rokok.jpg',
            'is_active' => true,
        ]);

        Image::create([
            'title' => 'Penyakit Jantung',
            'category' => 'penyakit',
            'description' => 'Dampak rokok terhadap penyakit jantung',
            'image_path' => 'images/penyakit-jantung.jpg',
            'is_active' => true,
        ]);

        Image::create([
            'title' => 'Stroke Akibat Merokok',
            'category' => 'penyakit',
            'description' => 'Hubungan merokok dengan stroke',
            'image_path' => 'images/stroke-akibat-merokok.jpg',
            'is_active' => true,
        ]);

        Image::create([
            'title' => 'Kampanye Stop Merokok',
            'category' => 'kampanye',
            'description' => 'Poster kampanye anti rokok',
            'image_path' => 'images/kampanye-stop-merokok.jpg',
            'is_active' => true,
        ]);
    }
}
