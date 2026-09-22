<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's products.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'ASUS Vivobook 15',
                'description' => 'Laptop untuk pekerjaan kantor, kuliah, multimedia, dan kebutuhan sehari-hari. Dilengkapi prosesor Intel Core i5 dan RAM 8GB.',
                'price' => 8500000,
                'stock' => 10,
                'category' => 'Laptop',
            ],
            [
                'name' => 'Lenovo ThinkPad X1 Carbon',
                'description' => 'Laptop bisnis premium dengan bodi ringan, keyboard nyaman, dan daya tahan baterai lama. Cocok untuk profesional.',
                'price' => 22000000,
                'stock' => 4,
                'category' => 'Laptop',
            ],
            [
                'name' => 'Apple MacBook Air M2',
                'description' => 'Laptop tipis dan ringan dengan chip M2, performa cepat dan senyap. Ideal untuk kreator dan mahasiswa.',
                'price' => 15999000,
                'stock' => 6,
                'category' => 'Laptop',
            ],
            [
                'name' => 'Logitech MX Keys',
                'description' => 'Keyboard wireless dengan tombol low-profile yang nyaman, lighting pintar, dan koneksi multi perangkat.',
                'price' => 1850000,
                'stock' => 25,
                'category' => 'Keyboard',
            ],
            [
                'name' => 'Keychron K3',
                'description' => 'Keyboard mekanik low-profile wireless dengan switch hot-swappable, mendukung Bluetooth dan USB-C.',
                'price' => 1350000,
                'stock' => 30,
                'category' => 'Keyboard',
            ],
            [
                'name' => 'Logitech MX Master 3S',
                'description' => 'Mouse wireless unggulan dengan sensor 8K DPI, scroll wheel magnetik, dan tombol samping yang dapat disesuaikan.',
                'price' => 1650000,
                'stock' => 40,
                'category' => 'Mouse',
            ],
            [
                'name' => 'Razer DeathAdder V2',
                'description' => 'Mouse gaming ergonomis dengan sensor optik 20K DPI, ringan, dan RGB Chroma.',
                'price' => 1150000,
                'stock' => 15,
                'category' => 'Mouse',
            ],
            [
                'name' => 'HP Pavilion 14',
                'description' => 'Laptop kelas menengah yang sudah tidak diproduksi, hanya untuk pengujian data non-aktif.',
                'price' => 9500000,
                'stock' => 0,
                'category' => 'Laptop',
                'is_active' => false,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => Str::slug($product['name'])],
                [
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'category' => $product['category'],
                    'is_active' => $product['is_active'] ?? true,
                ],
            );
        }
    }
}
