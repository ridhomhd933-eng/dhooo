<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Member;
use App\Models\Service;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar transaksi
     */
    public function index()
    {
        // Eager loading agar aplikasi tidak lambat saat data banyak
        $transaksis = Transaksi::with(['pelanggan', 'member', 'service'])->latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Menampilkan form tambah transaksi
     */
    public function create()
    {
        $pelanggans = Pelanggan::with('member')->get();
        $services = Service::all();
        return view('transaksi.create', compact('pelanggans', 'services'));
    }

    /**
     * Menyimpan transaksi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id'   => 'required|exists:pelanggans,id',
            'service_id'     => 'required|exists:services,id',
            'berat'          => 'required|numeric|min:0.1',
            'status_bayar'   => 'required',
            'status_laundry' => 'required',
            'tanggal_masuk'  => 'required|date',
        ]);

        // Generate Kode Transaksi Otomatis (TRX-YYYYMMDD-001)
        $today = date('Ymd');
        $count = Transaksi::whereDate('created_at', date('Y-m-d'))->count() + 1;
        $kode_transaksi = 'TRX-' . $today . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        // Cari data member untuk mendapatkan ID member (jika ada)
        $member = Member::where('pelanggan_id', $request->pelanggan_id)->first();

        // Ambil harga asli dari service untuk hitung total di server (keamanan)
        $service = Service::findOrFail($request->service_id);
        $total_bayar = $request->berat * $service->harga;

        // Logika Diskon Member (Server-side)
        if ($member && $member->status == 'aktif') {
            if ($member->level == 'gold') $total_bayar *= 0.85;
            elseif ($member->level == 'platinum') $total_bayar *= 0.90;
            elseif ($member->level == 'silver') $total_bayar *= 0.95;
        }

        Transaksi::create([
            'kode_transaksi' => $kode_transaksi,
            'pelanggan_id'   => $request->pelanggan_id,
            'member_id'      => $member ? $member->id : null,
            'service_id'     => $request->service_id,
            'berat'          => $request->berat,
            'total_bayar'    => round($total_bayar),
            'status_bayar'   => $request->status_bayar,
            'status_laundry' => $request->status_laundry,
            'tanggal_masuk'  => $request->tanggal_masuk,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi Berhasil Ditambahkan!');
    }

    /**
     * Menampilkan detail transaksi
     */
    public function show($id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'member', 'service'])->findOrFail($id);
        return view('transaksi.show', compact('transaksi'));
    }

    /**
     * Menampilkan form edit transaksi
     */
    public function edit($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $pelanggans = Pelanggan::all();
        $services = Service::all();
        // Members dipanggil untuk relasi jika diperlukan di view
        $members = Member::all();

        return view('transaksi.edit', compact('transaksi', 'pelanggans', 'services', 'members'));
    }

    /**
     * Memperbarui data transaksi (Logika Update)
     */
    public function update(Request $request, $id)
    {
        // 1. Validasi: 'status' diambil dari name="status" di Blade Edit
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'service_id'   => 'required|exists:services,id',
            'berat'        => 'required|numeric|min:0.1',
            'status'       => 'required', // Ini menampung Lunas/Belum Lunas
        ]);

        $transaksi = Transaksi::findOrFail($id);

        // 2. Hitung ulang total harga berdasarkan input terbaru (Server-side calculation)
        $service = Service::findOrFail($request->service_id);
        $total_bayar = $request->berat * $service->harga;

        // 3. Cek Diskon Member Terbaru
        $member = Member::where('pelanggan_id', $request->pelanggan_id)->first();
        if ($member && $member->status == 'aktif') {
            $level = strtolower($member->level);
            if ($level == 'gold') $total_bayar *= 0.85;
            elseif ($level == 'platinum') $total_bayar *= 0.90;
            elseif ($level == 'silver') $total_bayar *= 0.95;
        }

        // 4. Eksekusi Update ke Database
        $transaksi->update([
            'pelanggan_id'   => $request->pelanggan_id,
            'member_id'      => $member ? $member->id : null,
            'service_id'     => $request->service_id,
            'berat'          => $request->berat,
            'total_bayar'    => round($total_bayar),
            'status_bayar'   => $request->status, // Mengisi kolom status_bayar dengan input 'status'
            'status_laundry' => $transaksi->status_laundry, // Nilai tetap/tidak diubah di form edit ini
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Data Transaksi berhasil diperbarui!');
    }

    /**
     * Menghapus transaksi
     */
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi Berhasil Dihapus!');
    }

    /**
     * Mencetak Laporan PDF
     */
    public function cetakPdf()
    {
        $transaksis = Transaksi::with(['pelanggan', 'service'])->latest()->get();

        $pdf = Pdf::loadView('transaksi.pdf', compact('transaksis'))
                  ->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-transaksi-laundry.pdf');
    }
}