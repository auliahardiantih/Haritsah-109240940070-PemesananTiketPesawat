<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Penerbangan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TiketController extends Controller
{
    public function index(Request $request)
    {
        $query = Penerbangan::query();

        if ($request->filled('asal')) {
            $query->where('asal', 'like', '%' . $request->asal . '%');
        }

        if ($request->filled('tujuan')) {
            $query->where(function ($q) use ($request) {
                $q->where('tujuan', 'like', '%' . $request->tujuan . '%')
                  ->orWhere('kota_tujuan', 'like', '%' . $request->tujuan . '%');
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('waktu_berangkat', $request->tanggal);
        }

        $penerbangans = $query->orderBy('waktu_berangkat')->get();
        $riwayat = Pemesanan::with('penerbangan')->latest()->take(5)->get();

        return view('tiket.index', compact('penerbangans', 'riwayat'));
    }

    public function pesan(Request $request)
    {
        $validated = $request->validate([
            'penerbangan_id' => 'required|exists:penerbangans,id',
            'nama_penumpang' => 'required|string|max:120',
            'email_penumpang' => 'required|email|max:120',
            'no_hp' => 'required|string|max:25',
            'jumlah_kursi' => 'required|integer|min:1|max:9',
        ]);

        $penerbangan = Penerbangan::findOrFail($validated['penerbangan_id']);

        if ($penerbangan->sisa_kursi < $validated['jumlah_kursi']) {
            return back()->with('error', 'Kursi tersisa tidak mencukupi untuk jumlah penumpang tersebut.');
        }

        $totalBayar = $penerbangan->harga * $validated['jumlah_kursi'];
        $kodeBooking = 'FLY-' . strtoupper(Str::random(6));

        $pemesanan = Pemesanan::create([
            'penerbangan_id' => $penerbangan->id,
            'kode_booking' => $kodeBooking,
            'nama_penumpang' => $validated['nama_penumpang'],
            'email_penumpang' => $validated['email_penumpang'],
            'no_hp' => $validated['no_hp'],
            'jumlah_kursi' => $validated['jumlah_kursi'],
            'total_bayar' => $totalBayar,
            'status' => 'Dikonfirmasi',
        ]);

        $penerbangan->decrement('sisa_kursi', $validated['jumlah_kursi']);

        return redirect()->route('tiket.index')
            ->with('success', "Tiket berhasil dipesan! Kode booking kamu: {$pemesanan->kode_booking}");
    }
}