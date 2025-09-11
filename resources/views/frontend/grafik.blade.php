@extends('layouts.frontend')

@section('content')
<div class="container">
  <h4 class="mb-4">📊 Grafik IPH Dinamis</h4>

  <div class="row mb-3">
    <div class="col-md-3">
      <label for="filterTahun">Tahun</label>
      <select id="filterTahun" class="form-control">
        @foreach($tahunTersedia as $tahun)
          <option value="{{ $tahun }}">{{ $tahun }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3">
      <label for="filterJenis">Jenis Data</label>
      <select id="filterJenis" class="form-control">
        <option value="nilai">Nilai Fluktuasi</option>
        <option value="perubahan">Perubahan Harga</option>
      </select>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <canvas id="grafikChart" height="300"></canvas>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let grafikChart;

document.getElementById('filterTahun').addEventListener('change', loadData);
document.getElementById('filterJenis').addEventListener('change', loadData);

async function loadData() {
  const tahun = document.getElementById('filterTahun').value;
  const jenis = document.getElementById('filterJenis').value;

  try {
    const response = await fetch(`/grafik/data?tahun=${tahun}&jenis=${jenis}`);
    const result = await response.json();

    const labels = jenis === 'bulanan' ? result.labelsBulanan : result.labelsMingguan;
    const data = jenis === 'bulanan' ? result.dataBulanan : result.dataMingguan;

    renderChart(labels, data, jenis);
  } catch (error) {
    console.error('Gagal ambil data grafik:', error);
  }
}

function renderChart(labels, data, jenis) {
  const ctx = document.getElementById('grafikChart').getContext('2d');

  if (grafikChart) grafikChart.destroy();

  grafikChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: jenis === 'bulanan' ? 'IPH Bulanan' : 'IPH Mingguan',
        data: data,
        borderColor: '#28a745',
        backgroundColor: 'rgba(40,167,69,0.1)',
        tension: 0.3,
        pointRadius: 3,
        fill: true
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: true },
        tooltip: {
          mode: 'index',
          intersect: false,
          callbacks: {
            label: function(context) {
              return `Nilai: ${context.parsed.y}`;
            }
          }
        }
      },
      scales: {
        x: {
          display: true,
          title: { display: true, text: 'Periode' },
          ticks: { autoSkip: true, maxTicksLimit: 20 }
        },
        y: {
          display: true,
          title: { display: true, text: 'Nilai' },
          beginAtZero: true
        }
      }
    }
  });
}

loadData(); // initial load
</script>
@endsection
