<x-layout title="Analitik | KelolaIn">
    <div class="dashboard-page analytics-page">
        <div class="dashboard-topbar">
            <div>
                <p class="eyebrow">Analitik keuangan</p>
                <h1>Pola pemasukan & pengeluaran.</h1>
                <p class="page-lead">Lihat tren bulanan dan komposisi kategori untuk memahami kebiasaan belanjamu.</p>
            </div>
            <a class="secondary-action" href="{{ route('dashboard') }}">Kembali ke dashboard</a>
        </div>

        <form class="period-filter dashboard-period-filter" method="get" action="{{ route('analytics') }}">
            <label><span class="sr-only">Bulan</span><select name="month"><option value="1" @selected($month === 1)>Januari</option><option value="2" @selected($month === 2)>Februari</option><option value="3" @selected($month === 3)>Maret</option><option value="4" @selected($month === 4)>April</option><option value="5" @selected($month === 5)>Mei</option><option value="6" @selected($month === 6)>Juni</option><option value="7" @selected($month === 7)>Juli</option><option value="8" @selected($month === 8)>Agustus</option><option value="9" @selected($month === 9)>September</option><option value="10" @selected($month === 10)>Oktober</option><option value="11" @selected($month === 11)>November</option><option value="12" @selected($month === 12)>Desember</option></select></label>
            <label><span class="sr-only">Tahun</span><select name="year"><option>{{ now()->year }}</option><option>{{ now()->year - 1 }}</option></select></label>
            <button class="secondary-action" type="submit">Terapkan</button>
        </form>

        <div class="dashboard-grid" id="analitik">
            <section class="panel monthly-panel">
                <div class="panel-heading"><div><span class="panel-label">Arus kas</span><h2>Pemasukan & pengeluaran per bulan {{ $year }}</h2></div></div>
                <div class="chart-legend"><span><i class="legend-dot income-dot"></i>Pemasukan</span><span><i class="legend-dot expense-dot"></i>Pengeluaran</span></div>
                <div class="bar-chart" role="img" aria-label="Grafik pemasukan dan pengeluaran per bulan {{ $year }}"><div class="bar-chart-grid"><span>Rp {{ number_format(max(1, $monthly->max(fn ($item) => max($item['income'], $item['expense']))) / 1000000, 1, ',', '.') }} jt</span><span>Rp 0</span></div><div class="bar-chart-columns">@foreach ($monthly as $item)<div class="month-column"><div class="month-bars"><span class="monthly-income" style="height: {{ $monthly->max(fn ($entry) => max($entry['income'], $entry['expense'])) > 0 ? max(4, ($item['income'] / $monthly->max(fn ($entry) => max($entry['income'], $entry['expense']))) * 100) : 4 }}%" title="Pemasukan {{ number_format($item['income'], 0, ',', '.') }}"></span><span class="monthly-expense" style="height: {{ $monthly->max(fn ($entry) => max($entry['income'], $entry['expense'])) > 0 ? max(4, ($item['expense'] / $monthly->max(fn ($entry) => max($entry['income'], $entry['expense']))) * 100) : 4 }}%" title="Pengeluaran {{ number_format($item['expense'], 0, ',', '.') }}"></span></div><small>{{ $item['label'] }}</small></div>@endforeach</div></div>
            </section>

            <section class="panel category-panel">
                <div class="panel-heading"><div><span class="panel-label">Komposisi</span><h2>Semua kategori (pemasukan & pengeluaran)</h2></div></div>
                <div class="donut-wrap">
                    <div class="donut-chart" role="img" aria-label="Grafik komposisi semua kategori">
                        @if ($totalAll > 0)
                            @php
                                $start = 0;
                            @endphp
                            @foreach ($allCategories->take(8) as $index => $category)
                                @php
                                    $pct = ($category['total'] / $totalAll) * 100;
                                    $deg = $pct * 3.6;
                                    $color = $category['jenis'] === 'pemasukan' 
                                        ? ($index === 0 ? '#2764e8' : ($index === 1 ? '#79a8f5' : ($index === 2 ? '#b8cff6' : '#e8eef8')))
                                        : ($index === 0 ? '#16866d' : ($index === 1 ? '#34a853' : ($index === 2 ? '#66bb6a' : '#a5d6a7')));
                                @endphp
                                <span style="--start: {{ $start }}deg; --deg: {{ $deg }}deg; --color: {{ $color }};" class="donut-slice" title="{{ $category['name'] }}: Rp {{ number_format($category['total'], 0, ',', '.') }}"></span>
                                @php $start += $deg; @endphp
                            @endforeach
                            @php
                                $remaining = 360 - $start;
                            @endphp
                            @if ($remaining > 0)
                                <span style="--start: {{ $start }}deg; --deg: {{ $remaining }}deg; --color: #e8eef8;" class="donut-slice"></span>
                            @endif
                        @else
                            <span style="--start: 0deg; --deg: 360deg; --color: #e8eef8;" class="donut-slice"></span>
                        @endif
                        <span class="donut-total">Rp {{ number_format($totalAll, 0, ',', '.') }}<small>Total</small></span>
                    </div>
                    <div class="category-legend">
                        @forelse ($allCategories->take(8) as $index => $category)
                            <div>
                                <i class="category-dot" style="background: {{ $category['jenis'] === 'pemasukan' ? ($index === 0 ? '#2764e8' : ($index === 1 ? '#79a8f5' : ($index === 2 ? '#b8cff6' : '#e8eef8'))) : ($index === 0 ? '#16866d' : ($index === 1 ? '#34a853' : ($index === 2 ? '#66bb6a' : '#a5d6a7'))) }};"></i>
                                <span>{{ $category['name'] }} <small>({{ ucfirst($category['jenis']) }})</small></span>
                                <strong>{{ $totalAll > 0 ? number_format(($category['total'] / $totalAll) * 100, 1) : 0 }}%</strong>
                            </div>
                        @empty
                            <div class="empty-chart-note">Belum ada data pada periode ini.</div>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>

        <div class="dashboard-grid lower-grid">
            <section class="panel category-bars-panel">
                <div class="panel-heading"><div><span class="panel-label">Perbandingan</span><h2>Pemasukan per kategori</h2></div><span class="panel-period">{{ now()->create($year, $month, 1)->translatedFormat('F Y') }}</span></div>
                <div class="category-bars">@forelse ($incomeByCategory->take(8) as $category)<div class="bar-row"><div><span>{{ $category['name'] }}</span><strong>Rp {{ number_format($category['total'], 0, ',', '.') }}</strong></div><div class="bar-track"><span style="width: {{ $income > 0 ? max(4, ($category['total'] / $income) * 100) : 4 }}%"></span></div></div>@empty<div class="empty-chart-note">Belum ada pemasukan pada periode ini.</div>@endforelse</div>
            </section>

            <section class="panel summary-panel">
                <div class="panel-heading"><div><span class="panel-label">Ringkasan</span><h2>Statistik {{ now()->create($year, $month, 1)->translatedFormat('F Y') }}</h2></div></div>
                <div class="metric-grid" style="grid-template-columns: repeat(2, 1fr);">
                    <article class="metric-card"><div class="metric-icon income-icon" aria-hidden="true">↙</div><div><span>Total pemasukan</span><strong>Rp {{ number_format($income, 0, ',', '.') }}</strong></div></article>
                    <article class="metric-card"><div class="metric-icon expense-icon" aria-hidden="true">↗</div><div><span>Total pengeluaran</span><strong>Rp {{ number_format($expense, 0, ',', '.') }}</strong></div></article>
                    <article class="metric-card"><div class="metric-icon saving-icon" aria-hidden="true">◎</div><div><span>Saldo periode</span><strong>Rp {{ number_format($income - $expense, 0, ',', '.') }}</strong></div></article>
                    <article class="metric-card"><div class="metric-icon saving-icon" aria-hidden="true">%</div><div><span>Rasio menabung</span><strong>{{ $income > 0 ? number_format((($income - $expense) / $income) * 100, 1, ',', '.') : 0 }}%</strong></div></article>
                </div>
            </section>
        </div>
    </div>
</x-layout>