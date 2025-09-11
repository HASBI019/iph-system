<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IphBulanan;
use App\Models\IphMingguan;

class GrafikController extends Controller
{
    public function index()
    {
        $tahunTersedia = IphBulanan::select('tahun')->distinct()->pluck('tahun')->sortDesc();
        return view('frontend.grafik', compact('tahunTersedia'));
    }

    public function getData(Request $request)
    {
        $tahun = $request->input('tahun', 2025);
        $jenis = $request->input('jenis', 'perubahan');

        $urutanBulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $bulanan = IphBulanan::where('tahun', $tahun)->get()->sortBy(function ($item) use ($urutanBulan) {
            return array_search($item->bulan, $urutanBulan);
        });

        $labelsBulanan = $bulanan->map(fn($b) => $b->bulan . ' ' . $b->tahun)->values();
        $dataBulanan = $bulanan->map(fn($b) => $jenis === 'nilai' ? ($b->nilai_fluktuasi ?? 0) : ($b->perubahan_harga ?? 0))->values();

        $mingguan = IphMingguan::where('tahun', $tahun)->get()->sortBy(function ($item) use ($urutanBulan) {
            return array_search($item->bulan, $urutanBulan) * 10 + $item->minggu_ke;
        });

        $labelsMingguan = $mingguan->map(fn($m) => 'M' . $m->minggu_ke . ' ' . $m->bulan)->values();
        $dataMingguan = $mingguan->map(fn($m) => $jenis === 'nilai' ? ($m->nilai_fluktuasi ?? 0) : ($m->perubahan_harga ?? 0))->values();

        return response()->json([
            'labelsBulanan' => $labelsBulanan,
            'dataBulanan' => $dataBulanan,
            'labelsMingguan' => $labelsMingguan,
            'dataMingguan' => $dataMingguan,
        ]);
    }
}
