<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Disease;

class ScanController extends Controller
{
    public function index()
    {
        return view('scan.index');
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'plant_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $image = $request->file('plant_image');
        
        // 1. Simpan gambar ke folder 'public/uploads'
        $path = $image->store('uploads', 'public');

        try {
            // 2. Kirim ke API Python (tetap sama)
            $response = Http::attach(
                'file', file_get_contents($image->getPathname()), $image->getClientOriginalName()
            )->post('http://127.0.0.1:5000/predict');

            if ($response->successful()) {
                $result = $response->json();
                $diseaseData = Disease::where('name', $result['class'])->first();

                return view('scan.index', [
                    'ai_class' => $result['class'],
                    'confidence' => $result['confidence'],
                    'disease_data' => $diseaseData,
                    'image_url' => asset('storage/' . $path) // Tambahkan URL gambar di sini
                ]);
            }
            return back()->withErrors(['Gagal menganalisis gambar.']);
        } catch (\Exception $e) {
            return back()->withErrors(['Server AI tidak aktif.']);
        }
    }
}