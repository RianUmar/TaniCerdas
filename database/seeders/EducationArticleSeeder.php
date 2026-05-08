<?php

namespace Database\Seeders;

use App\Models\EducationArticle;
use Illuminate\Database\Seeder;

class EducationArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Cara Pemupukan Padi yang Tepat dan Efisien',
                'category' => 'Pemupukan',
                'summary' => 'Panduan lengkap pemupukan padi mulai dari jenis pupuk, dosis, hingga waktu aplikasi yang tepat untuk hasil panen maksimal.',
                'content' => "Pemupukan adalah salah satu faktor kunci dalam budidaya padi. Berikut panduan lengkapnya:\n\n1. JENIS PUPUK YANG DIBUTUHKAN\nPadi membutuhkan tiga unsur hara utama:\n- Nitrogen (N): untuk pertumbuhan daun dan batang\n- Fosfor (P): untuk perkembangan akar dan pembungaan\n- Kalium (K): untuk ketahanan tanaman dan kualitas gabah\n\n2. DOSIS PEMUPUKAN\nUntuk 1 hektar lahan padi:\n- Urea: 200-250 kg\n- SP-36: 100 kg\n- KCl: 100 kg\n\n3. WAKTU APLIKASI\n- Pemupukan dasar (saat tanam): SP-36 dan KCl seluruhnya + 1/3 Urea\n- Pemupukan susulan 1 (umur 21 hari): 1/3 Urea\n- Pemupukan susulan 2 (umur 42 hari): 1/3 Urea\n\n4. TIPS PENTING\n- Lakukan pemupukan saat pagi atau sore hari\n- Pastikan lahan dalam kondisi macak-macak (tidak terlalu kering atau tergenang)\n- Hindari pemupukan saat hujan lebat untuk mencegah pencucian pupuk",
            ],
            [
                'title' => 'Mengenali dan Mengendalikan Hama Wereng Coklat',
                'category' => 'Hama & Penyakit',
                'summary' => 'Wereng coklat adalah hama utama padi yang dapat menyebabkan gagal panen. Pelajari cara mengenali dan mengendalikannya.',
                'content' => "Wereng coklat (Nilaparvata lugens) adalah salah satu hama paling merusak pada tanaman padi.\n\nCIRI-CIRI SERANGAN:\n- Tanaman padi menguning dan mengering dari bawah ke atas\n- Ditemukan serangga kecil berwarna coklat di pangkal batang\n- Tanaman layu mendadak (hopperburn)\n\nSIKLUS HIDUP:\nWereng coklat berkembang biak sangat cepat. Satu generasi berlangsung 20-30 hari dan seekor betina dapat menghasilkan 100-500 telur.\n\nCARA PENGENDALIAN:\n\n1. Pengendalian Kultur Teknis\n- Gunakan varietas tahan wereng (Inpari 13, Inpari 32, Ciherang)\n- Atur jarak tanam yang tidak terlalu rapat\n- Hindari pemupukan nitrogen berlebihan\n\n2. Pengendalian Biologis\n- Pelihara musuh alami: laba-laba, kepik, dan parasitoid telur\n- Tanam tanaman refugia di pematang sawah\n\n3. Pengendalian Kimia (jika populasi tinggi)\n- Gunakan insektisida berbahan aktif buprofezin atau imidakloprid\n- Semprotkan pada pangkal batang padi\n- Lakukan rotasi insektisida untuk mencegah resistensi",
            ],
            [
                'title' => 'Teknik Irigasi Hemat Air untuk Sawah',
                'category' => 'Irigasi',
                'summary' => 'Teknik irigasi berselang (intermittent irrigation) terbukti menghemat air hingga 30% tanpa mengurangi hasil panen padi.',
                'content' => "Irigasi berselang atau Alternate Wetting and Drying (AWD) adalah teknik pengairan sawah yang efisien.\n\nAPA ITU IRIGASI BERSELANG?\nIrigasi berselang adalah teknik pengairan dengan cara mengairi sawah secara berkala, tidak terus-menerus tergenang.\n\nMANFAAT:\n- Menghemat air 20-30%\n- Mengurangi emisi gas metana\n- Memperkuat akar tanaman\n- Mengurangi serangan hama keong mas\n\nCARA PELAKSANAAN:\n\nFase Vegetatif (0-45 hari setelah tanam):\n- Pertahankan genangan 2-5 cm\n- Biarkan air surut hingga 5 cm di bawah permukaan tanah\n- Airi kembali setelah 2-3 hari\n\nFase Reproduktif (45-80 hari):\n- Pertahankan genangan 2-5 cm terus-menerus\n- Fase ini kritis, jangan sampai kekurangan air\n\nFase Pematangan (80 hari - panen):\n- Kurangi pengairan secara bertahap\n- Hentikan pengairan 7-10 hari sebelum panen\n\nALAT BANTU:\nGunakan pipa paralon berlubang yang ditancapkan di sawah sebagai indikator ketinggian air.",
            ],
            [
                'title' => 'Budidaya Tomat: Dari Benih hingga Panen',
                'category' => 'Budidaya',
                'summary' => 'Panduan lengkap budidaya tomat mulai dari pemilihan benih, persemaian, penanaman, perawatan, hingga panen.',
                'content' => "Tomat adalah salah satu sayuran yang memiliki nilai ekonomi tinggi. Berikut panduan budidayanya:\n\n1. PEMILIHAN VARIETAS\nPilih varietas sesuai tujuan:\n- Untuk konsumsi segar: Servo, Permata, Betavila\n- Untuk industri: Arthaloka, Ratna\n\n2. PERSEMAIAN\n- Siapkan media semai: campuran tanah, kompos, dan pasir (1:1:1)\n- Semai benih sedalam 0.5 cm\n- Siram setiap hari, jaga kelembaban\n- Bibit siap pindah tanam setelah 25-30 hari (tinggi 15-20 cm)\n\n3. PERSIAPAN LAHAN\n- Olah tanah sedalam 30 cm\n- Buat bedengan lebar 100-120 cm, tinggi 30 cm\n- Tambahkan pupuk kandang 20-30 ton/ha\n- pH tanah ideal: 6.0-6.8\n\n4. PENANAMAN\n- Jarak tanam: 60 x 70 cm\n- Tanam pada sore hari atau saat mendung\n- Siram segera setelah tanam\n\n5. PERAWATAN\n- Pasang ajir setinggi 1.5-2 m saat tanaman berumur 2 minggu\n- Lakukan pemangkasan tunas air secara rutin\n- Pemupukan susulan setiap 2 minggu\n\n6. PANEN\n- Tomat siap panen umur 60-90 hari setelah tanam\n- Panen saat buah berwarna merah 70-80%\n- Panen setiap 2-3 hari sekali",
            ],
            [
                'title' => 'Membuat Pupuk Kompos dari Limbah Pertanian',
                'category' => 'Pemupukan',
                'summary' => 'Cara mudah membuat pupuk kompos berkualitas dari jerami, sekam, dan sisa tanaman untuk mengurangi biaya produksi.',
                'content' => "Pupuk kompos adalah pupuk organik yang dibuat dari penguraian bahan organik. Membuat sendiri dapat menghemat biaya produksi.\n\nBAHAN YANG DIBUTUHKAN:\n- Jerami padi atau sisa tanaman: 500 kg\n- Kotoran ternak: 100 kg\n- Dedak/bekatul: 10 kg\n- Dekomposer (EM4 atau MOL): 1 liter\n- Air secukupnya\n\nCARA PEMBUATAN:\n\n1. Cacah jerami menjadi potongan 5-10 cm\n2. Buat lapisan pertama jerami setebal 20 cm\n3. Tambahkan lapisan kotoran ternak dan dedak\n4. Siram dengan larutan dekomposer (1 liter EM4 + 100 liter air)\n5. Ulangi lapisan hingga ketinggian 1-1.5 meter\n6. Tutup dengan terpal atau plastik\n\nPERAWATAN:\n- Balik tumpukan setiap 7-10 hari\n- Jaga kelembaban (tidak terlalu basah/kering)\n- Suhu ideal: 40-60°C\n\nKOMPOS MATANG:\nKompos siap digunakan setelah 4-6 minggu, ditandai dengan:\n- Warna coklat kehitaman\n- Tekstur remah\n- Tidak berbau menyengat\n- Suhu sudah turun ke suhu ruang\n\nDOSIS PENGGUNAAN:\n- Padi sawah: 2-3 ton/ha\n- Sayuran: 10-20 ton/ha\n- Buah-buahan: 20-40 kg/pohon/tahun",
            ],
        ];

        foreach ($articles as $article) {
            EducationArticle::create($article);
        }
    }
}
