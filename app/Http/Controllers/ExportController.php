<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IphMingguan;
use App\Models\IphBulanan;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ArrayExport;

class ExportController extends Controller
{
    // Export IPH Mingguan (Normal)
    public function mingguan()
    {
        $data = IphMingguan::all()->map(function ($item) {
            return [
                'ID' => $item->id,
                'Tahun' => $item->tahun,
                'Bulan' => $item->bulan,
                'Minggu Ke' => $item->minggu_ke,
                'Perubahan Harga' => $this->formatPresisi($item->perubahan_harga),
                'Status Harga' => $item->status_harga,
                'Fluktuasi Tertinggi' => $item->fluktuasi_tertinggi,
                'Komoditas 1' => $item->nama_komoditas_1,
                'Andil 1' => $this->formatPresisi($item->nilai_andil_1),
                'Komoditas 2' => $item->nama_komoditas_2,
                'Andil 2' => $this->formatPresisi($item->nilai_andil_2),
                'Komoditas 3' => $item->nama_komoditas_3,
                'Andil 3' => $this->formatPresisi($item->nilai_andil_3),
                'Komoditas 4' => $item->nama_komoditas_4,
                'Andil 4' => $this->formatPresisi($item->nilai_andil_4),
                'Komoditas 5' => $item->nama_komoditas_5,
                'Andil 5' => $this->formatPresisi($item->nilai_andil_5),
                'Disparitas Harga' => $this->formatPresisi($item->disparitas_harga),
                'Nilai Fluktuasi' => $this->formatPresisi($item->nilai_fluktuasi),
                'Jenis' => 'Mingguan',
            ];
        })->toArray();

        $headings = [
            'ID', 'Tahun', 'Bulan', 'Minggu Ke',
            'Perubahan Harga', 'Status Harga', 'Fluktuasi Tertinggi',
            'Komoditas 1', 'Andil 1', 'Komoditas 2', 'Andil 2',
            'Komoditas 3', 'Andil 3', 'Komoditas 4', 'Andil 4',
            'Komoditas 5', 'Andil 5',
            'Disparitas Harga', 'Nilai Fluktuasi',
            'Jenis'
        ];

        return Excel::download(new ArrayExport($data, $headings), 'IPH_Mingguan.xlsx');
    }

    // Export IPH Bulanan (Normal)
    public function bulanan()
    {
        $data = IphBulanan::all()->map(function ($item) {
            return [
                'ID' => $item->id,
                'Tahun' => $item->tahun,
                'Bulan' => $item->bulan,
                'Perubahan Harga' => $this->formatPresisi($item->perubahan_harga),
                'Status Harga' => $item->status_harga,
                'Fluktuasi Tertinggi' => $item->fluktuasi_tertinggi,
                'Komoditas 1' => $item->nama_komoditas_1,
                'Andil 1' => $this->formatPresisi($item->nilai_andil_1),
                'Komoditas 2' => $item->nama_komoditas_2,
                'Andil 2' => $this->formatPresisi($item->nilai_andil_2),
                'Komoditas 3' => $item->nama_komoditas_3,
                'Andil 3' => $this->formatPresisi($item->nilai_andil_3),
                'Komoditas 4' => $item->nama_komoditas_4,
                'Andil 4' => $this->formatPresisi($item->nilai_andil_4),
                'Komoditas 5' => $item->nama_komoditas_5,
                'Andil 5' => $this->formatPresisi($item->nilai_andil_5),
                'Disparitas Harga' => $this->formatPresisi($item->disparitas_harga),
                'Nilai Fluktuasi' => $this->formatPresisi($item->nilai_fluktuasi),
                'Jenis' => 'Bulanan',
            ];
        })->toArray();

        $headings = [
            'ID', 'Tahun', 'Bulan',
            'Perubahan Harga', 'Status Harga', 'Fluktuasi Tertinggi',
            'Komoditas 1', 'Andil 1', 'Komoditas 2', 'Andil 2',
            'Komoditas 3', 'Andil 3', 'Komoditas 4', 'Andil 4',
            'Komoditas 5', 'Andil 5',
            'Disparitas Harga', 'Nilai Fluktuasi',
            'Jenis'
        ];

        return Excel::download(new ArrayExport($data, $headings), 'IPH_Bulanan.xlsx');
    }

    // Export IPH Mingguan (Flat Format)
    public function exportFlatMingguan()
    {
        $data = IphMingguan::all();
        $flat = [];

        $bulanMap = $this->bulanMap();

        foreach ($data as $item) {
            for ($i = 1; $i <= 5; $i++) {
                $komoditas = $item->{"nama_komoditas_$i"};
                $andil = $item->{"nilai_andil_$i"};

                if ($komoditas && $andil !== null) {
                  $flat[] = [
    'Tahun' => $item->tahun,
    'Bulan' => $item->bulan,
    'Urutan Bulan' => $bulanMap[$item->bulan] ?? null,
    'Minggu Ke' => $item->minggu_ke,
    'Jenis' => 'Mingguan',
    'Komoditas' => $komoditas,
    'Andil' => $this->formatPresisi($andil),
    'Perubahan Harga' => $this->formatPresisi($item->perubahan_harga),
    'Status Harga' => $this->statusHarga($item->perubahan_harga),
    'Disparitas Harga' => $this->formatPresisi($item->disparitas_harga),
    'Nilai Fluktuasi' => $this->formatPresisi($item->nilai_fluktuasi),
];

                }
            }
        }

       $headings = [
    'Tahun', 'Bulan', 'Urutan Bulan', 'Minggu Ke', 'Jenis',
    'Komoditas', 'Andil', 'Perubahan Harga', 'Status Harga',
    'Disparitas Harga', 'Nilai Fluktuasi'
];


        return Excel::download(new ArrayExport($flat, $headings), 'IPH_Mingguan_Flat.xlsx');
    }

    // Export IPH Bulanan (Flat Format)
    public function exportFlatBulanan()
    {
        $data = IphBulanan::all();
        $flat = [];

        $bulanMap = $this->bulanMap();

        foreach ($data as $item) {
            for ($i = 1; $i <= 5; $i++) {
                $komoditas = $item->{"nama_komoditas_$i"};
                $andil = $item->{"nilai_andil_$i"};

                if ($komoditas && $andil !== null) {
                  $flat[] = [
    'Tahun' => $item->tahun,
    'Bulan' => $item->bulan,
    'Urutan Bulan' => $bulanMap[$item->bulan] ?? null,
    'Jenis' => 'Bulanan',
    'Komoditas' => $komoditas,
    'Andil' => $this->formatPresisi($andil),
    'Perubahan Harga' => $this->formatPresisi($item->perubahan_harga),
    'Status Harga' => $this->statusHarga($item->perubahan_harga),
    'Disparitas Harga' => $this->formatPresisi($item->disparitas_harga),
    'Nilai Fluktuasi' => $this->formatPresisi($item->nilai_fluktuasi),
];

                }
            }
        }

      $headings = [
    'Tahun', 'Bulan', 'Urutan Bulan', 'Jenis',
    'Komoditas', 'Andil', 'Perubahan Harga', 'Status Harga',
    'Disparitas Harga', 'Nilai Fluktuasi'
];


        return Excel::download(new ArrayExport($flat, $headings), 'IPH_Bulanan_Flat.xlsx');
    }

    // Format angka dengan presisi dan koma
    private function formatPresisi($value, $digit = 4)
    {
        return is_numeric($value)
            ? number_format((float) $value, $digit, ',', '.')
            : '';
    }
    private function statusHarga($value)
{
    if (!is_numeric($value)) return '-';
    $value = (float) $value;
    if ($value > 0) return 'Naik';
    if ($value < 0) return 'Turun';
    return 'Stabil';
}


        // Urutan bulan
    private function bulanMap()
    {
        return [
            'Januari' => 1,
            'Februari' => 2,
            'Maret' => 3,
            'April' => 4,
            'Mei' => 5,
            'Juni' => 6,
            'Juli' => 7,
            'Agustus' => 8,
            'September' => 9,
            'Oktober' => 10,
            'November' => 11,
            'Desember' => 12,
        ];
    }
    public function exportGabungan()
{
    $mingguan = IphMingguan::all()->map(function ($item) {
        return [
            'ID' => $item->id,
            'Tahun' => $item->tahun,
            'Bulan' => $item->bulan,
            'Minggu Ke' => $item->minggu_ke,
            'Perubahan Harga' => $this->formatPresisi($item->perubahan_harga),
            'Status Harga' => $item->status_harga,
            'Fluktuasi Tertinggi' => $item->fluktuasi_tertinggi,
            'Komoditas 1' => $item->nama_komoditas_1,
            'Andil 1' => $this->formatPresisi($item->nilai_andil_1),
            'Komoditas 2' => $item->nama_komoditas_2,
            'Andil 2' => $this->formatPresisi($item->nilai_andil_2),
            'Komoditas 3' => $item->nama_komoditas_3,
            'Andil 3' => $this->formatPresisi($item->nilai_andil_3),
            'Komoditas 4' => $item->nama_komoditas_4,
            'Andil 4' => $this->formatPresisi($item->nilai_andil_4),
            'Komoditas 5' => $item->nama_komoditas_5,
            'Andil 5' => $this->formatPresisi($item->nilai_andil_5),
            'Disparitas Harga' => $this->formatPresisi($item->disparitas_harga),
            'Nilai Fluktuasi' => $this->formatPresisi($item->nilai_fluktuasi),
            'Jenis' => 'Mingguan',
        ];
    });

    $bulanan = IphBulanan::all()->map(function ($item) {
        return [
            'ID' => $item->id,
            'Tahun' => $item->tahun,
            'Bulan' => $item->bulan,
            'Minggu Ke' => null,
            'Perubahan Harga' => $this->formatPresisi($item->perubahan_harga),
            'Status Harga' => $item->status_harga,
            'Fluktuasi Tertinggi' => $item->fluktuasi_tertinggi,
            'Komoditas 1' => $item->nama_komoditas_1,
            'Andil 1' => $this->formatPresisi($item->nilai_andil_1),
            'Komoditas 2' => $item->nama_komoditas_2,
            'Andil 2' => $this->formatPresisi($item->nilai_andil_2),
            'Komoditas 3' => $item->nama_komoditas_3,
            'Andil 3' => $this->formatPresisi($item->nilai_andil_3),
            'Komoditas 4' => $item->nama_komoditas_4,
            'Andil 4' => $this->formatPresisi($item->nilai_andil_4),
            'Komoditas 5' => $item->nama_komoditas_5,
            'Andil 5' => $this->formatPresisi($item->nilai_andil_5),
            'Disparitas Harga' => $this->formatPresisi($item->disparitas_harga),
            'Nilai Fluktuasi' => $this->formatPresisi($item->nilai_fluktuasi),
            'Jenis' => 'Bulanan',
        ];
    });

    $gabungan = $mingguan->merge($bulanan)->toArray();

    $headings = [
        'ID', 'Tahun', 'Bulan', 'Minggu Ke',
        'Perubahan Harga', 'Status Harga', 'Fluktuasi Tertinggi',
        'Komoditas 1', 'Andil 1', 'Komoditas 2', 'Andil 2',
        'Komoditas 3', 'Andil 3', 'Komoditas 4', 'Andil 4',
        'Komoditas 5', 'Andil 5',
        'Disparitas Harga', 'Nilai Fluktuasi',
        'Jenis'
    ];

    return Excel::download(new ArrayExport($gabungan, $headings), 'IPH_Gabungan.xlsx');
}

    public function exportGabunganFlat()
{
    $mingguan = IphMingguan::all();
    $bulanan = IphBulanan::all();
    $flat = [];
    $bulanMap = $this->bulanMap();

    // Mingguan
    foreach ($mingguan as $item) {
        for ($i = 1; $i <= 5; $i++) {
            $komoditas = $item->{"nama_komoditas_$i"};
            $andil = $item->{"nilai_andil_$i"};

            if ($komoditas && $andil !== null) {
                $flat[] = [
                    'Tahun' => $item->tahun,
                    'Bulan' => $item->bulan,
                    'Urutan Bulan' => $bulanMap[$item->bulan] ?? null,
                    'Minggu Ke' => $item->minggu_ke,
                    'Jenis' => 'Mingguan',
                    'Komoditas' => $komoditas,
                    'Andil' => $this->formatPresisi($andil),
                    'Perubahan Harga' => $this->formatPresisi($item->perubahan_harga),
                    'Status Harga' => $this->statusHarga($item->perubahan_harga),
                    'Disparitas Harga' => $this->formatPresisi($item->disparitas_harga),
                    'Nilai Fluktuasi' => $this->formatPresisi($item->nilai_fluktuasi),
                ];
            }
        }
    }

    // Bulanan
    foreach ($bulanan as $item) {
        for ($i = 1; $i <= 5; $i++) {
            $komoditas = $item->{"nama_komoditas_$i"};
            $andil = $item->{"nilai_andil_$i"};

            if ($komoditas && $andil !== null) {
                $flat[] = [
                    'Tahun' => $item->tahun,
                    'Bulan' => $item->bulan,
                    'Urutan Bulan' => $bulanMap[$item->bulan] ?? null,
                    'Minggu Ke' => null,
                    'Jenis' => 'Bulanan',
                    'Komoditas' => $komoditas,
                    'Andil' => $this->formatPresisi($andil),
                    'Perubahan Harga' => $this->formatPresisi($item->perubahan_harga),
                    'Status Harga' => $this->statusHarga($item->perubahan_harga),
                    'Disparitas Harga' => $this->formatPresisi($item->disparitas_harga),
                    'Nilai Fluktuasi' => $this->formatPresisi($item->nilai_fluktuasi),
                ];
            }
        }
    }

    $headings = [
        'Tahun', 'Bulan', 'Urutan Bulan', 'Minggu Ke', 'Jenis',
        'Komoditas', 'Andil', 'Perubahan Harga', 'Status Harga',
        'Disparitas Harga', 'Nilai Fluktuasi'
    ];

    return Excel::download(new ArrayExport($flat, $headings), 'IPH_Gabungan_Flat.xlsx');
}

}
