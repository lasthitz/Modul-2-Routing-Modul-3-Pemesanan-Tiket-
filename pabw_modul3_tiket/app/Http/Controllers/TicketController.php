<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TicketController extends Controller
{
    // Tampilkan form pemesanan tiket
    public function form()
    {
        // Data statis untuk dropdown
        $tujuan = ['Bandung', 'Jakarta', 'Surabaya', 'Yogyakarta'];
        $kelas  = ['Economy', 'Business', 'VIP'];

        return view('tiket_form', compact('tujuan', 'kelas'));
    }

    // Proses data form dan tampilkan hasil
    public function proses(Request $request)
    {
        $validated = $request->validate([
            'nama'    => 'required|string|max:100',
            'email'   => 'required|email',
            'tujuan'  => 'required|string',
            'tanggal' => 'required|date',
            'jumlah'  => 'required|integer|min:1',
            'kelas'   => 'required|string',
        ]);

        // Harga per kelas
        $hargaKelas = [
            'Economy'  => 100000,
            'Business' => 180000,
            'VIP'      => 250000,
        ];

        // Biaya tambahan per tujuan
        $biayaTujuan = [
            'Bandung'    => 0,
            'Jakarta'    => 20000,
            'Surabaya'   => 40000,
            'Yogyakarta' => 30000,
        ];

        $hargaDasar = $hargaKelas[$validated['kelas']] ?? 0;
        $biaya      = $biayaTujuan[$validated['tujuan']] ?? 0;
        $subtotal   = ($hargaDasar + $biaya) * (int)$validated['jumlah'];

        // Diskon 10% kalau beli ≥5 tiket
        $diskon = (int)$validated['jumlah'] >= 5 ? 0.1 * $subtotal : 0;
        $total  = $subtotal - $diskon;

        return view('tiket_hasil', [
            'data'       => $validated,
            'hargaDasar' => $hargaDasar,
            'biaya'      => $biaya,
            'subtotal'   => $subtotal,
            'diskon'     => $diskon,
            'total'      => $total,
        ]);
    }
}
