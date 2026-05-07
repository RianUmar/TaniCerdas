<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Disease;

class DiseaseSeeder extends Seeder
{
    public function run(): void
    {
        $diseases = [
            // APEL
            ['name' => 'Apple___Apple_scab', 'plant' => 'Apel', 'desc' => 'Bercak coklat zaitun pada daun dan buah.', 'sol' => 'Gunakan fungisida berbahan aktif captan atau mancozeb.'],
            ['name' => 'Apple___Black_rot', 'plant' => 'Apel', 'desc' => 'Bercak coklat pada daun (frog-eye) dan pembusukan hitam pada buah.', 'sol' => 'Pangkas cabang yang mati dan gunakan fungisida sulfur.'],
            ['name' => 'Apple___Cedar_apple_rust', 'plant' => 'Apel', 'desc' => 'Bercak oranye terang pada permukaan atas daun.', 'sol' => 'Jauhkan tanaman dari inang alternatif (pohon cedar) dan gunakan fungisida.'],
            ['name' => 'Apple___healthy', 'plant' => 'Apel', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Pertahankan pemupukan dan penyiraman rutin.'],

            // CHERRY & BLUEBERRY
            ['name' => 'Blueberry___healthy', 'plant' => 'Blueberry', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Jaga kelembapan tanah.'],
            ['name' => 'Cherry_(including_sour)___Powdery_mildew', 'plant' => 'Ceri', 'desc' => 'Lapisan putih seperti tepung pada daun muda.', 'sol' => 'Gunakan fungisida berbasis sulfur atau kalium bikarbonat.'],
            ['name' => 'Cherry_(including_sour)___healthy', 'plant' => 'Ceri', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Lakukan pemangkasan rutin.'],

            // JAGUNG (CORN)
            ['name' => 'Corn_(maize)___Cercospora_leaf_spot Gray_leaf_spot', 'plant' => 'Jagung', 'desc' => 'Bercak abu-abu persegi panjang sejajar urat daun.', 'sol' => 'Rotasi tanaman dan gunakan benih varietas tahan.'],
            ['name' => 'Corn_(maize)___Common_rust_', 'plant' => 'Jagung', 'desc' => 'Pustul coklat kemerahan pada kedua sisi daun.', 'sol' => 'Gunakan fungisida jika infeksi mencapai 10% dari luas daun.'],
            ['name' => 'Corn_(maize)___Northern_Leaf_Blight', 'plant' => 'Jagung', 'desc' => 'Bercak besar berbentuk cerutu pada daun.', 'sol' => 'Kelola sisa tanaman dengan pembajakan tanah.'],
            ['name' => 'Corn_(maize)___healthy', 'plant' => 'Jagung', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Jaga kebersihan lahan dari gulma.'],

            // ANGGUR (GRAPE)
            ['name' => 'Grape___Black_rot', 'plant' => 'Anggur', 'desc' => 'Bercak coklat kemerahan pada daun dan buah mengkerut hitam.', 'sol' => 'Pangkas bagian yang terinfeksi dan bakar.'],
            ['name' => 'Grape___Esca_(Black_Measles)', 'plant' => 'Anggur', 'desc' => 'Garis-garis kuning pada daun dan bintik hitam pada kulit buah.', 'sol' => 'Hindari luka pada batang saat musim hujan.'],
            ['name' => 'Grape___Leaf_blight_(Isariopsis_Leaf_Spot)', 'plant' => 'Anggur', 'desc' => 'Bercak coklat besar tidak beraturan pada daun tua.', 'sol' => 'Gunakan fungisida tembaga atau tembaga hidroksida.'],
            ['name' => 'Grape___healthy', 'plant' => 'Anggur', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Lakukan pemupukan organik secara teratur.'],

            // JERUK (ORANGE)
            ['name' => 'Orange___Haunglongbing_(Citrus_greening)', 'plant' => 'Jeruk', 'desc' => 'Daun menguning tidak merata dan buah tetap hijau/pahit.', 'sol' => 'Kendalikan vektor serangga (kutu loncat) dan musnahkan pohon terinfeksi.'],

            // PEACH & PEPPER
            ['name' => 'Peach___Bacterial_spot', 'plant' => 'Persik', 'desc' => 'Bercak air kecil pada daun yang berubah menjadi lubang.', 'sol' => 'Gunakan semprotan antibiotik khusus tanaman atau tembaga.'],
            ['name' => 'Peach___healthy', 'plant' => 'Persik', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Pantau kesehatan daun secara rutin.'],
            ['name' => 'Pepper,_bell___Bacterial_spot', 'plant' => 'Paprika/Cabai', 'desc' => 'Bercak kecil gelap berkerak pada daun dan buah.', 'sol' => 'Jangan menyiram daun secara langsung (gunakan irigasi tetes).'],
            ['name' => 'Pepper,_bell___healthy', 'plant' => 'Paprika/Cabai', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Jaga jarak tanam agar sirkulasi udara baik.'],

            // KENTANG (POTATO)
            ['name' => 'Potato___Early_blight', 'plant' => 'Kentang', 'desc' => 'Bercak coklat konsentris (seperti target) pada daun tua.', 'sol' => 'Lakukan rotasi tanaman dan gunakan fungisida chlorothalonil.'],
            ['name' => 'Potato___Late_blight', 'plant' => 'Kentang', 'desc' => 'Bercak basah gelap yang meluas cepat hingga tanaman busuk.', 'sol' => 'Gunakan benih sehat dan aplikasikan fungisida pelindung.'],
            ['name' => 'Potato___healthy', 'plant' => 'Kentang', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Pastikan tanah memiliki drainase yang baik.'],

            // LAIN-LAIN
            ['name' => 'Raspberry___healthy', 'plant' => 'Raspberry', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Lakukan pembersihan sisa tanaman.'],
            ['name' => 'Soybean___healthy', 'plant' => 'Kedelai', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Perhatikan kecukupan unsur hara makro.'],
            ['name' => 'Squash___Powdery_mildew', 'plant' => 'Labu', 'desc' => 'Bercak putih seperti bedak pada seluruh permukaan daun.', 'sol' => 'Gunakan minyak mimba (neem oil) atau susu encer.'],
            ['name' => 'Strawberry___Leaf_scorch', 'plant' => 'Stroberi', 'desc' => 'Bercak ungu kemerahan yang meluas hingga daun mengering.', 'sol' => 'Tanam di area dengan penyinaran matahari penuh.'],
            ['name' => 'Strawberry___healthy', 'plant' => 'Stroberi', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Berikan mulsa untuk menjaga kebersihan buah.'],

            // TOMAT (TOMATO)
            ['name' => 'Tomato___Bacterial_spot', 'plant' => 'Tomat', 'desc' => 'Bercak hitam kecil dikelilingi warna kuning.', 'sol' => 'Hindari penggunaan air irigasi yang terkontaminasi.'],
            ['name' => 'Tomato___Early_blight', 'plant' => 'Tomat', 'desc' => 'Bercak target pada daun bawah dekat tanah.', 'sol' => 'Lakukan pemangkasan daun bawah (peruning).'],
            ['name' => 'Tomato___Late_blight', 'plant' => 'Tomat', 'desc' => 'Pembusukan coklat pada batang dan daun.', 'sol' => 'Tanam di musim kemarau atau gunakan naungan hujan.'],
            ['name' => 'Tomato___Leaf_Mold', 'plant' => 'Tomat', 'desc' => 'Bercak kuning di atas daun dan jamur abu-abu di bawah daun.', 'sol' => 'Tingkatkan sirkulasi udara di dalam greenhouse.'],
            ['name' => 'Tomato___Septoria_leaf_spot', 'plant' => 'Tomat', 'desc' => 'Bercak abu-abu kecil dengan pinggiran gelap.', 'sol' => 'Bersihkan sisa tanaman setelah panen.'],
            ['name' => 'Tomato___Spider_mites Two-spotted_spider_mite', 'plant' => 'Tomat', 'desc' => 'Bintik-bintik putih halus dan terdapat jaring laba-laba.', 'sol' => 'Gunakan akarisida atau semprotan air kuat.'],
            ['name' => 'Tomato___Target_Spot', 'plant' => 'Tomat', 'desc' => 'Bercak melingkar dengan titik pusat gelap.', 'sol' => 'Pertahankan sanitasi lahan yang ketat.'],
            ['name' => 'Tomato___Tomato_Yellow_Leaf_Curl_Virus', 'plant' => 'Tomat', 'desc' => 'Daun mengecil, mengeriting ke atas, dan tanaman kerdil.', 'sol' => 'Kendalikan kutu kebul (whitefly) menggunakan perangkap kuning.'],
            ['name' => 'Tomato___Tomato_mosaic_virus', 'plant' => 'Tomat', 'desc' => 'Daun belang hijau muda/tua dan berubah bentuk.', 'sol' => 'Jangan merokok di dekat tanaman dan sterilkan alat pertanian.'],
            ['name' => 'Tomato___healthy', 'plant' => 'Tomat', 'desc' => 'Tanaman dalam kondisi sehat.', 'sol' => 'Berikan pupuk NPK secara berkala.'],
        ];

        foreach ($diseases as $d) {
            Disease::updateOrCreate(['name' => $d['name']], [
                'plant_type' => $d['plant'],
                'description' => $d['desc'],
                'solution' => $d['sol']
            ]);
        }
    }
}