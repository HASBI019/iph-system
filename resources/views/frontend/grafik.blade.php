@extends('layouts.frontend')

@section('content')
<div class="container my-5">
    <div class="text-center mb-4">
        <h4 class="mb-1">📊 Grafik Dinamis Indeks Perkembangan Harga (IPH)</h4>
        <p class="text-muted">Analisis visual data perkembangan harga berdasarkan periode waktu.</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <p class="mb-0 fw-bold">⚙️ Filter Data</p>
        </div>
        <div class="card-body">
            <div class="row mb-4 align-items-end">
                {{-- Filter Tahun --}}
                <div class="col-md-4 mb-3">
                    <label for="filterTahun" class="form-label"><strong>Tahun</strong></label>
                    <select id="filterTahun" class="form-select">
                        @foreach($tahunTersedia as $tahun)
                            <option value="{{ $tahun }}" {{ $loop->first ? 'selected' : '' }}>{{ $tahun }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Tipe Data --}}
                <div class="col-md-4 mb-3">
                    <label for="filterTipe" class="form-label"><strong>Tipe Data</strong></label>
                    <select id="filterTipe" class="form-select">
                        <option value="bulanan" selected>IPH Bulanan</option>
                        <option value="mingguan">IPH Mingguan</option>
                    </select>
                </div>

                {{-- --- FILTER BULAN BARU (AWALNYA TERSEMBUNYI) --- --}}
                <div class="col-md-4 mb-3" id="bulanFilterContainer" style="display: none;">
                    <label for="filterBulan" class="form-label"><strong>Bulan</strong></label>
                    <select id="filterBulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        <option value="Januari">Januari</option>
                        <option value="Februari">Februari</option>
                        <option value="Maret">Maret</option>
                        <option value="April">April</option>
                        <option value="Mei">Mei</option>
                        <option value="Juni">Juni</option>
                        <option value="Juli">Juli</option>
                        <option value="Agustus">Agustus</option>
                        <option value="September">September</option>
                        <option value="Oktober">Oktober</option>
                        <option value="November">November</option>
                        <option value="Desember">Desember</option>
                    </select>
                </div>

                {{-- Filter Metrik --}}
                <div class="col-md-4 mb-3">
                    <label for="filterMetrik" class="form-label"><strong>Metrik yang Ditampilkan</strong></label>
                    <select id="filterMetrik" class="form-select">
                        <option value="nilai" selected>Nilai Fluktuasi</option>
                        <option value="perubahan">Perubahan Harga (%)</option>
                    </select>
                </div>
            </div>

            <div style="height: 400px;">
                 <canvas id="grafikChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Bagian Narasi Data --}}
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-light">
            <p class="mb-0 fw-bold">💡 Analisis & Wawasan Data</p>
        </div>
        <div class="card-body">
            <div id="narasiContainer">
                <p class="text-muted">Memuat analisis data...</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let grafikChart;
    const ctx = document.getElementById('grafikChart').getContext('2d');
    
    // --- BARU --- Ambil elemen filter bulan
    const bulanFilterContainer = document.getElementById('bulanFilterContainer');
    const filterBulan = document.getElementById('filterBulan');
    const filterTipe = document.getElementById('filterTipe');

    // Tambahkan event listener untuk semua filter
    document.getElementById('filterTahun').addEventListener('change', loadData);
    filterMetrik.addEventListener('change', loadData);
    filterBulan.addEventListener('change', loadData); // --- BARU --- Event listener untuk bulan

    // --- LOGIKA UTAMA TAMPIL/SEMBUNYI FILTER BULAN ---
    filterTipe.addEventListener('change', function() {
        if (this.value === 'mingguan') {
            bulanFilterContainer.style.display = 'block'; // Tampilkan
        } else {
            bulanFilterContainer.style.display = 'none'; // Sembunyikan
            filterBulan.value = ''; // Reset pilihan bulan
        }
        loadData(); // Muat ulang data setiap kali tipe berubah
    });

    async function loadData() {
        const tahun = document.getElementById('filterTahun').value;
        const tipe = document.getElementById('filterTipe').value;
        const metrik = document.getElementById('filterMetrik').value;
        const bulan = filterBulan.value; // Ambil nilai bulan

        document.getElementById('narasiContainer').innerHTML = `<p class="text-muted">Menganalisis data untuk tahun ${tahun}...</p>`;

        try {
            // --- PERUBAHAN --- Bangun URL dengan parameter dinamis
            let url = `/grafik/data?tahun=${tahun}&tipe=${tipe}&metrik=${metrik}`;
            if (tipe === 'mingguan' && bulan) {
                url += `&bulan=${bulan}`;
            }

            const response = await fetch(url);
            if (!response.ok) throw new Error('Gagal memuat data dari server.');
            
            const result = await response.json();
            const tipeLabel = filterTipe.options[filterTipe.selectedIndex].text;
            const metrikLabel = document.getElementById('filterMetrik').options[document.getElementById('filterMetrik').selectedIndex].text;

            renderChart(result.labels, result.data, `${tipeLabel} - ${metrikLabel}`);
            
            // --- PERUBAHAN --- Kirim info bulan ke narasi
            const bulanLabel = bulan ? `pada bulan ${bulan}` : '';
            generateNarasi(result.labels, result.data, metrikLabel, tahun, bulanLabel);

        } catch (error) {
            console.error('Gagal mengambil data grafik:', error);
            document.getElementById('narasiContainer').innerHTML = `<p class="text-danger">Gagal memuat analisis data.</p>`;
        }
    }

    function renderChart(labels, data, chartLabel) {
        // ... (Fungsi renderChart tetap sama, tidak perlu diubah)
        if (grafikChart) {
            grafikChart.destroy();
        }
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(54, 162, 235, 0.6)');
        gradient.addColorStop(1, 'rgba(54, 162, 235, 0.05)');
        grafikChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: chartLabel,
                    data: data,
                    borderColor: 'rgba(54, 162, 235, 1)',
                    backgroundColor: gradient, 
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                    pointBorderColor: '#1100ffff',
                    pointHoverRadius: 7,
                    pointHoverBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { font: { size: 14, weight: 'bold'}}},
                    tooltip: { mode: 'index', intersect: false, backgroundColor: '#333', titleFont: { size: 14, weight: 'bold' }, bodyFont: { size: 12 }, padding: 10, cornerRadius: 5}
                },
                scales: {
                    x: { title: { display: true, text: 'Periode Waktu', font: { size: 12, weight: 'bold' }}},
                    y: { title: { display: true, text: 'Nilai', font: { size: 12, weight: 'bold' }}, beginAtZero: false}
                }
            }
        });
    }

    // --- PERUBAHAN --- Fungsi narasi sekarang menerima parameter bulan
    function generateNarasi(labels, data, metrikLabel, tahun, bulanLabel) {
        const container = document.getElementById('narasiContainer');
        if (!data || data.length === 0 || !labels || labels.length === 0) {
            container.innerHTML = '<p>Data tidak ditemukan untuk filter yang dipilih.</p>';
            return;
        }
        let maxVal = -Infinity, minVal = Infinity, maxIndex = -1, minIndex = -1, sum = 0, numericDataCount = 0;
        data.forEach((value, index) => {
            const numValue = parseFloat(value);
            if (!isNaN(numValue)) {
                if (numValue > maxVal) { maxVal = numValue; maxIndex = index; }
                if (numValue < minVal) { minVal = numValue; minIndex = index; }
                sum += numValue;
                numericDataCount++;
            }
        });
        if (numericDataCount === 0) {
            container.innerHTML = '<p>Tidak ada data numerik yang valid untuk dianalisis.</p>';
            return;
        }
        const avgVal = sum / numericDataCount;
        const maxLabel = labels[maxIndex];
        const minLabel = labels[minIndex];
        const narasi = `
            <p>
                Berdasarkan data <strong>${metrikLabel}</strong> untuk tahun <strong>${tahun}</strong> ${bulanLabel}, terlihat adanya fluktuasi nilai sepanjang periode.
            </p>
            <ul>
                <li>Puncak tertinggi tercatat pada periode <strong>${maxLabel}</strong> dengan nilai mencapai <strong>${maxVal.toFixed(3)}</strong>.</li>
                <li>Sementara itu, titik terendah terjadi pada periode <strong>${minLabel}</strong> dengan nilai <strong>${minVal.toFixed(3)}</strong>.</li>
                <li>Nilai rata-rata untuk <strong>${metrikLabel}</strong> sepanjang periode ini adalah sekitar <strong>${avgVal.toFixed(3)}</strong>.</li>
            </ul>
            <p class="mt-3 fst-italic text-muted small">
                *Narasi ini dibuat secara otomatis berdasarkan data yang ditampilkan pada grafik di atas.
            </p>
        `;
        container.innerHTML = narasi;
    }

    // Panggil fungsi saat halaman pertama kali dimuat
    document.addEventListener('DOMContentLoaded', loadData);
</script>
@endpush