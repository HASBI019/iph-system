<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\IphBulanan; // Pastikan Anda sudah membuat model ini
use App\Models\IphMingguan; // Pastikan Anda sudah membuat model ini

class GrafikController extends Controller
{
    /**
     * Menampilkan halaman grafik dengan data tahun yang tersedia.
     */
    public function index()
    {
        // Ambil tahun unik dari kedua tabel
        $tahunBulanan = IphBulanan::select('tahun')->distinct()->pluck('tahun');
        $tahunMingguan = IphMingguan::select('tahun')->distinct()->pluck('tahun');

        // Gabungkan, ambil yang unik, dan urutkan
        $tahunTersedia = $tahunBulanan->merge($tahunMingguan)->unique()->sortDesc();

        return view('frontend.grafik', compact('tahunTersedia')); // Asumsi nama file blade Anda adalah grafik.blade.php
    }

    /**
     * Menyediakan data dalam format JSON untuk Chart.js.
     */
   /**
     * Menyediakan data dalam format JSON untuk Chart.js.
     */
    public function getData(Request $request)
    {
        // Validasi input dari request
        $request->validate([
            'tahun' => 'required|integer',
            'tipe' => 'required|in:bulanan,mingguan',
            'metrik' => 'required|in:nilai,perubahan',
            'bulan' => 'nullable|string', // --- BARU --- Validasi untuk filter bulan (opsional)
        ]);

        $tahun = $request->input('tahun');
        $tipe = $request->input('tipe');
        $metrik = $request->input('metrik');
        $bulan = $request->input('bulan'); // --- BARU --- Ambil input bulan

        $kolomMetrik = ($metrik == 'nilai') ? 'nilai_fluktuasi' : 'perubahan_harga';
        $labels = [];
        $data = [];

        // Urutan bulan yang benar untuk sorting di database
        $monthOrder = "CASE
            WHEN bulan = 'Januari' THEN 1 WHEN bulan = 'Februari' THEN 2 WHEN bulan = 'Maret' THEN 3
            WHEN bulan = 'April' THEN 4 WHEN bulan = 'Mei' THEN 5 WHEN bulan = 'Juni' THEN 6
            WHEN bulan = 'Juli' THEN 7 WHEN bulan = 'Agustus' THEN 8 WHEN bulan = 'September' THEN 9
            WHEN bulan = 'Oktober' THEN 10 WHEN bulan = 'November' THEN 11 WHEN bulan = 'Desember' THEN 12
            END";

        if ($tipe == 'bulanan') {
            $results = IphBulanan::where('tahun', $tahun)
                ->orderByRaw($monthOrder)
                ->get();

            foreach ($results as $item) {
                $labels[] = $item->bulan;
                $data[] = $item->{$kolomMetrik};
            }
        } else { // mingguan
            $query = IphMingguan::where('tahun', $tahun);

            // --- PERUBAHAN UTAMA --- Terapkan filter bulan jika ada
            if ($bulan) {
                $query->where('bulan', $bulan);
            }

            $results = $query->orderByRaw($monthOrder)
                ->orderBy('minggu_ke', 'asc')
                ->get();
            // --- AKHIR PERUBAHAN ---

            foreach ($results as $item) {
                // Membuat label lebih deskriptif, contoh: "Januari (M1)"
                $labels[] = $item->bulan . ' (M' . $item->minggu_ke . ')';
                $data[] = $item->{$kolomMetrik};
            }
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }
}