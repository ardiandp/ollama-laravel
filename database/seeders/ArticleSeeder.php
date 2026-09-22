<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's articles.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Rekomendasi Laptop untuk Mahasiswa',
                'content' => 'Untuk mahasiswa, laptop yang ideal adalah yang ringan, memiliki daya tahan baterai lama, dan cukup bertenaga untuk tugas kuliah hingga multimedia. Salah satu pilihan yang tersedia di Toko ABC adalah ASUS Vivobook 15 dengan harga Rp8.500.000. Laptop ini cocok untuk pekerjaan kantor, kuliah, multimedia, dan kebutuhan sehari-hari. Pastikan memilih spesifikasi RAM yang cukup dan penyimpanan SSD agar tetap responsif.',
            ],
            [
                'title' => 'Panduan Memilih Keyboard Mekanik',
                'content' => 'Keyboard mekanik menawarkan pengalaman mengetik yang lebih nyaman dan awet. Perhatikan jenis switch (linear, tactile, atau clicky), ukuran layout (full-size, TKL, atau 60%), serta dukungan koneksi wired atau wireless. Di Toko ABC, tersedia Keychron K3 dengan switch hot-swappable serta Logitech MX Keys untuk pengguna yang lebih menyukai keyboard low-profile.',
            ],
            [
                'title' => 'Cara Memilih Mouse untuk Produktivitas',
                'content' => 'Mouse produktivitas yang baik harus nyaman digenggam, memiliki sensor presisi, dan mendukung koneksi multi perangkat. Logitech MX Master 3S adalah pilihan unggulan dengan sensor 8K DPI dan scroll wheel magnetik yang tersedia di Toko ABC. Pengguna yang hobi bermain game dapat mempertimbangkan Razer DeathAdder V2 yang ringan dan ergonomis.',
            ],
            [
                'title' => 'Tips Memilih Laptop di bawah 10 Juta',
                'content' => 'Untuk anggaran di bawah Rp10 juta, fokuslah pada kebutuhan utama: prosesor, RAM minimal 8GB, dan penyimpanan SSD. Di Toko ABC, ASUS Vivobook 15 hadir dengan harga Rp8.500.000 dan stok 10 unit, sehingga menjadi pilihan yang layak dipertimbangkan untuk kebutuhan harian.',
            ],
        ];

        foreach ($articles as $article) {
            Article::updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'content' => $article['content'],
                    'is_published' => true,
                ],
            );
        }
    }
}
