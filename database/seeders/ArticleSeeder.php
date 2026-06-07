<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::create([
            'title' => 'Bahaya Merokok bagi Kesehatan Paru-Paru',
            'slug' => 'bahaya-merokok-bagi-kesehatan-paru-paru',
            'category' => 'bahaya_rokok',
            'image_path' => 'https://picsum.photos/seed/bahaya_rokok/600/400',
            'excerpt' => 'Rokok mengandung lebih dari 7.000 bahan kimia berbahaya yang merusak paru-paru secara perlahan.',
            'content' => 'Merokok merupakan penyebab utama berbagai penyakit paru-paru. Asap rokok mengandung lebih dari 7.000 bahan kimia, di mana 70 di antaranya bersifat karsinogenik. Nikotin menyebabkan kecanduan, sementara tar dan karbon monoksida merusak jaringan paru-paru. Paparan jangka panjang dapat menyebabkan Penyakit Paru Obstruktif Kronis (PPOK), emfisema, dan bronkitis kronis. PPOK ditandai dengan penyempitan saluran pernapasan yang irreversible, menyebabkan sesak napas dan batuk kronis. Emfisema terjadi ketika kantong udara (alveoli) di paru-paru rusak, mengurangi kemampuan paru-paru menyerap oksigen. Bronkitis kronis ditandai dengan peradangan dan pembengkakan saluran bronkial yang menghasilkan lendir berlebih. Menurut WHO, merokok membunuh lebih dari 8 juta orang setiap tahunnya, dan 1,2 juta di antaranya adalah perokok pasif. Berhenti merokok dapat secara signifikan memperbaiki fungsi paru-paru dan mengurangi risiko kanker paru-paru hingga 50% setelah 10 tahun.',
            'author' => 'SmokeGuard',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Article::create([
            'title' => 'Cara Efektif Berhenti Merokok',
            'slug' => 'cara-efektif-berhenti-merokok',
            'category' => 'cara_berhenti',
            'image_path' => 'https://picsum.photos/seed/cara_berhenti/600/400',
            'excerpt' => 'Temukan metode berhenti merokok yang paling sesuai dengan kepribadian dan kebutuhan Anda.',
            'content' => 'Berhenti merokok adalah perjalanan yang menantang namun sangat mungkin dilakukan dengan strategi yang tepat. Metode cold turkey atau berhenti total sekaligus cocok bagi mereka yang memiliki tekad kuat dan siap menghadapi gejala putus nikotin yang umumnya berlangsung 2-4 minggu. Terapi Pengganti Nikotin (NRT) seperti permen karet nikotin, patch, atau inhaler dapat mengurangi gejala putus nikotin hingga 50-70%. Konseling dan terapi perilaku membantu mengidentifikasi pemicu merokok dan mengembangkan strategi coping. Obat resep seperti bupropion dan varenicline bekerja pada reseptor otak untuk mengurangi keinginan merokok. Dukungan kelompok dan aplikasi kesehatan seperti SmokeGuard dapat memberikan motivasi harian dan tracking kemajuan. Faktanya, seseorang rata-rata membutuhkan 6-11 percobaan sebelum berhasil berhenti merokok secara permanen. Jangan menyerah, setiap percobaan adalah langkah menuju kesuksesan.',
            'author' => 'SmokeGuard',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Article::create([
            'title' => 'Dampak Asap Rokok bagi Perokok Pasif',
            'slug' => 'dampak-asap-rokok-bagi-perokok-pasif',
            'category' => 'dampak_asap',
            'image_path' => 'https://picsum.photos/seed/dampak_asap/600/400',
            'excerpt' => 'Asap rook tidak hanya membahayakan perokok, tetapi juga orang-orang di sekitarnya.',
            'content' => 'Perokok pasif adalah individu yang tidak merokok namun menghirup asap rokok dari perokok aktif. Paparan asap rokok mengandung racun yang sama dengan yang dihirup perokok aktif. Anak-anak yang terpapar asap rokok berisiko lebih tinggi mengalami infeksi saluran pernapasan, asma, infeksi telinga, dan sindrom kematian bayi mendadak (SIDS). Ibu hamil yang terpapar asap rokok berisiko melahirkan bayi dengan berat badan rendah, kelahiran prematur, dan gangguan perkembangan paru-paru janin. Pada orang dewasa, paparan jangka panjang meningkatkan risiko penyakit jantung koroner hingga 25-30% dan kanker paru-paru hingga 20-30%. Tidak ada tingkat aman untuk paparan asap rokok. Ventilasi ruangan dan pemisahan ruang merokok tidak cukup efektif melindungi perokok pasif. Satu-satunya cara melindungi orang tersayang adalah dengan menciptakan lingkungan bebas asap rokok.',
            'author' => 'SmokeGuard',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Article::create([
            'title' => 'Kisah Inspiratif Mantan Perokok Berat',
            'slug' => 'kisah-inspiratif-mantan-perokok-berat',
            'category' => 'kisah_mantan',
            'image_path' => 'https://picsum.photos/seed/kisah_mantan/600/400',
            'excerpt' => 'Perjalanan seorang mantan perokok berat yang berhasil berhenti setelah 20 tahun kecanduan.',
            'content' => 'Budi (45 tahun) mulai merokok sejak usia 18 tahun dan menjadi perokok berat dengan konsumsi 2 bungkus per hari selama 20 tahun. Ia sudah mencoba berhenti berkali-kali namun selalu gagal karena gejala putus nikotin yang berat. Titik balik terjadi ketika ia didiagnosis mengalami bronkitis kronis dan dokter memperingatkannya bahwa ia berisiko tinggi terkena PPOK. Dengan dukungan keluarga dan menggunakan kombinasi NRT serta konseling, Budi memulai perjalanan berhentinya. Minggu pertama adalah yang terberat, dengan gejala sakit kepala, cemas, dan keinginan merokok yang intens. Namun dengan dukungan aplikasi SmokeGuard yang melacak progresnya, ia bisa melewati masa-masa sulit tersebut. Setelah 3 bulan, fungsi paru-parunya mulai membaik dan batuk kronisnya berkurang drastis. Satu tahun bebas rokok, Budi mengaku napasnya terasa lebih lega, energinya meningkat, dan ia bisa berlari lagi tanpa sesak. Kini Budi aktif menjadi relawan untuk membantu sesama perokok yang ingin berhenti. Pesannya: tidak ada kata terlambat untuk berhenti merokok.',
            'author' => 'SmokeGuard',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Article::create([
            'title' => 'Tips Menjaga Kesehatan Paru-Paru',
            'slug' => 'tips-menjaga-kesehatan-paru-paru',
            'category' => 'kesehatan_paru',
            'image_path' => 'https://picsum.photos/seed/kesehatan_paru/600/400',
            'excerpt' => 'Paru-paru yang sehat adalah kunci hidup berkualitas. Berikut tips menjaganya.',
            'content' => 'Menjaga kesehatan paru-paru sangat penting untuk kualitas hidup yang optimal. Olahraga teratur seperti berjalan cepat, berlari, berenang, atau bersepeda selama 30 menit sehari dapat meningkatkan kapasitas paru-paru dan sirkulasi oksigen. Konsumsi makanan kaya antioksidan seperti buah beri, apel, brokoli, bayam, dan tomat membantu melindungi jaringan paru-paru dari kerusakan oksidatif. Hindari paparan polusi udara dengan menggunakan masker saat bepergian dan memasang pembersih udara di rumah. Lakukan senam pernapasan dalam (deep breathing exercises) setiap hari untuk memperkuat diafragma dan meningkatkan efisiensi pernapasan. Vaksinasi flu dan pneumonia secara rutin melindungi paru-paru dari infeksi. Tidur yang cukup (7-9 jam per malam) memberikan waktu bagi tubuh untuk memperbaiki jaringan paru-paru. Jika Anda perokok, langkah terbaik adalah berhenti merokok sekarang juga. Pemeriksaan kesehatan paru-paru secara rutin, termasuk spirometri, disarankan terutama bagi mereka yang memiliki riwayat merokok atau bekerja di lingkungan berdebu.',
            'author' => 'SmokeGuard',
            'is_published' => true,
            'published_at' => now(),
        ]);
    }
}
