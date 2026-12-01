<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat Akun Produser (Admin) & Akun Klien untuk Demo
        User::create([
            'name' => 'Produser Utama',
            'email' => 'admin@soundcraft.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        User::create([
            'name' => 'Raka Musisi (Client)',
            'email' => 'client@soundcraft.test',
            'password' => Hash::make('password'),
            'role' => 'client',
            'phone' => '089876543210',
        ]);

        // 2. Membuat Kategori Jasa Musik
        $catBeat = Category::create([
            'name' => 'Custom Beat Production',
            'slug' => 'custom-beat-production',
        ]);

        $catMix = Category::create([
            'name' => 'Mixing & Mastering',
            'slug' => 'mixing-mastering',
        ]);

        $catSound = Category::create([
            'name' => 'Sound Design & SFX',
            'slug' => 'sound-design-sfx',
        ]);

        // 3. Membuat Paket Layanan Jasa
        Service::create([
            'category_id' => $catBeat->id,
            'title' => 'Exclusive Custom Hip-Hop / R&B Beat',
            'description' => 'Pembuatan instrumen beat eksklusif sesuai referensi tempo (BPM) dan mood yang kamu inginkan. Termasuk file WAV + Trackout Stems.',
            'base_price' => 500000,
            'estimated_days' => 4,
            'max_revisions' => 3,
        ]);

        Service::create([
            'category_id' => $catMix->id,
            'title' => 'Full Song Mixing & Mastering (Up to 30 Stems)',
            'description' => 'Balancing vokal dan instrumen, EQ, kompresi, hingga mastering siap rilis ke Spotify & Apple Music (-14 LUFS).',
            'base_price' => 350000,
            'estimated_days' => 3,
            'max_revisions' => 2,
        ]);

        Service::create([
            'category_id' => $catSound->id,
            'title' => 'Custom Game / Video Sound Design & Foley',
            'description' => 'Pembuatan efek suara orisinal untuk trailer game, film pendek, atau kebutuhan konten kreator.',
            'base_price' => 250000,
            'estimated_days' => 2,
            'max_revisions' => 2,
        ]);
    }
}