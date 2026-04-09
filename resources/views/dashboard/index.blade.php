@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Stat cards --}}
    <div class="stats-row">
        <div class="glass-panel stat-card">
            <div class="stat-card-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                </svg>
            </div>
            <div>
                <div class="stat-card-label">Data Stok</div>
                <div class="stat-card-value">20</div>
            </div>
        </div>
        <div class="glass-panel stat-card">
            <div class="stat-card-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 8 16 12 12 16"/>
                    <line x1="8" y1="12" x2="16" y2="12"/>
                </svg>
            </div>
            <div>
                <div class="stat-card-label">Barang Masuk</div>
                <div class="stat-card-value">15</div>
            </div>
        </div>
        <div class="glass-panel stat-card">
            <div class="stat-card-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <polyline points="12 16 8 12 12 8"/>
                    <line x1="16" y1="12" x2="8" y2="12"/>
                </svg>
            </div>
            <div>
                <div class="stat-card-label">Barang Keluar</div>
                <div class="stat-card-value">5</div>
            </div>
        </div>
    </div>

    {{-- Alert --}}
    <div class="alert-info">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#92400e" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        Stok barang telah mencapai batas minimum
    </div>

    {{-- Table --}}
    <div class="glass-panel table-panel">
        <div class="table-toolbar">
            <div class="table-show">
                Tampilan
                <select id="perPage" onchange="changePerPage(this)">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
                data
            </div>
            <div class="search-box">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#9aa5bb" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"/>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
                <input type="text" id="searchInput" placeholder="Cari" oninput="filterTable()">
            </div>
        </div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Stock</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <tr><td>1</td><td>A001</td><td>Helm Proyek</td><td>5</td></tr>
                <tr><td>2</td><td>A002</td><td>Sepatu</td><td>5</td></tr>
                <tr><td>3</td><td>A003</td><td>Kertas</td><td>5</td></tr>
                <tr><td>4</td><td>A004</td><td>Pena</td><td>5</td></tr>
            </tbody>
        </table>
        <div class="table-footer" id="tableFooter">Menampilkan 4 sampai 4 dari 4 data</div>
    </div>
@endsection

@push('scripts')
<script>
    function filterTable() {
        const q = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#tableBody tr');
        let v = 0;
        rows.forEach(r => {
            const show = r.textContent.toLowerCase().includes(q);
            r.style.display = show ? '' : 'none';
            if (show) v++;
        });
        updateFooter(v, rows.length);
    }
    function changePerPage(s) {
        const max = parseInt(s.value);
        const rows = document.querySelectorAll('#tableBody tr');
        let v = 0;
        rows.forEach((r, i) => {
            if (i < max) { r.style.display = ''; v++; }
            else r.style.display = 'none';
        });
        updateFooter(v, rows.length);
    }
    function updateFooter(s, t) {
        document.getElementById('tableFooter').textContent = `Menampilkan ${s} sampai ${s} dari ${t} data`;
    }
</script>
@endpush
