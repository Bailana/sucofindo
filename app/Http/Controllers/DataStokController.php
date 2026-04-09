<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DataStokController extends Controller
{
    public function index()
    {
        // ── 1. Stok real-time: total masuk - total keluar per id_barang ──────────
        $stok = DB::table('barang_masuk')
            ->select(
                'barang_masuk.id_barang',
                'barang_masuk.nama_barang',
                DB::raw('SUM(barang_masuk.jumlah_item) as total_masuk'),
                DB::raw('COALESCE(SUM(bk.jumlah), 0) as total_keluar'),
                DB::raw('SUM(barang_masuk.jumlah_item) - COALESCE(SUM(bk.jumlah), 0) as stok')
            )
            ->leftJoin(
                DB::raw('(SELECT id_barang, SUM(jumlah) as jumlah FROM barang_keluar GROUP BY id_barang) as bk'),
                'barang_masuk.id_barang', '=', 'bk.id_barang'
            )
            ->whereNotNull('barang_masuk.id_barang')
            ->groupBy('barang_masuk.id_barang', 'barang_masuk.nama_barang')
            ->orderBy('barang_masuk.id_barang')
            ->get();

        // ── 2. Rata-rata pemakaian harian dari barang keluar ────────────────────
        $keluarStats = DB::table('barang_keluar')
            ->select(
                'id_barang',
                DB::raw('SUM(jumlah) as total_keluar'),
                DB::raw('MIN(tanggal_keluar) as first_keluar')
            )
            ->groupBy('id_barang')
            ->get()
            ->keyBy('id_barang');

        // ── 3. Lead Time: rata-rata jarak antar pengiriman barang masuk ─────────
        $masukDates = DB::table('barang_masuk')
            ->select('id_barang', 'tanggal_masuk')
            ->whereNotNull('id_barang')
            ->whereNotNull('tanggal_masuk')
            ->orderBy('id_barang')
            ->orderBy('tanggal_masuk')
            ->get()
            ->groupBy('id_barang');

        $leadTimeMap = [];
        foreach ($masukDates as $idBarang => $records) {
            $dates = $records->pluck('tanggal_masuk')->unique()->values()->toArray();
            if (count($dates) < 2) {
                $leadTimeMap[$idBarang] = 7; // default 7 hari jika hanya 1 pengiriman
            } else {
                $diffs = [];
                for ($i = 1; $i < count($dates); $i++) {
                    $diff = Carbon::parse($dates[$i - 1])->diffInDays(Carbon::parse($dates[$i]));
                    if ($diff > 0) {
                        $diffs[] = $diff;
                    }
                }
                $leadTimeMap[$idBarang] = count($diffs) > 0
                    ? (int) round(array_sum($diffs) / count($diffs))
                    : 7;
            }
        }

        // ── 4. Gabungkan ROP ke setiap item ─────────────────────────────────────
        $today = Carbon::today();
        foreach ($stok as $item) {
            $ks = $keluarStats[$item->id_barang] ?? null;
            if ($ks && $ks->total_keluar > 0 && $ks->first_keluar) {
                $days = max(1, Carbon::parse($ks->first_keluar)->diffInDays($today) + 1);
                $item->avg_daily_usage = round($ks->total_keluar / $days, 2);
            } else {
                $item->avg_daily_usage = 0;
            }
            $item->lead_time = $leadTimeMap[$item->id_barang] ?? 7;
            $item->rop       = (int) ceil($item->avg_daily_usage * $item->lead_time);
        }

        return view('data-stok.index', compact('stok'));
    }
}
