<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan.index');
    }

    public function analyze(Request $request)
    {
        // 1. Validasi file yang diunggah
        $request->validate([
            'plant_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $image = $request->file('plant_image');
        $imagePath = $image->getPathname();
        $imageName = $image->getClientOriginalName();

        try {
            // 2. Laravel mengirim gambar ke API Python menggunakan HTTP Client
            $response = Http::attach(
                'file', file_get_contents($imagePath), $imageName
            )->post('http://127.0.0.1:5000/predict'); // Ini alamat server Flask kita

            // 3. Menangkap hasil dari Python
            if ($response->successful()) {
                $result = $response->json();
                
                // Nanti, Anda bisa menambahkan logika untuk mencari solusi di tabel 'diseases'
                // berdasarkan $result['class']
                
                return back()->with('success', 'Hasil Deteksi AI: ' . $result['class'] . ' (Tingkat Keyakinan: ' . $result['confidence'] . '%)');
            }

            return back()->withErrors(['Terjadi kesalahan pada server AI.']);

        } catch (\Exception $e) {
            // Jika server Python belum dijalankan
            return back()->withErrors(['Server AI (Python) tidak dapat dihubungi. Pastikan Flask sudah berjalan.']);
        }
    }
}