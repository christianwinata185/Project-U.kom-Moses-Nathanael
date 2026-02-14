<?php

namespace App\Http\Controllers;
use App\Models\Transaksi;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;
use SweetAlert2\Laravel\Swal;

class SiswaController extends Controller
{
    // Show
    public function index()
    {
        $totalBukuTersedia = Buku::where('stok_tersedia', '>', 0)->count();
        $bukuDipinjamSiswa = Transaksi::where('id_user', Auth::id())->where('status', 'dipinjam')->count();
        $riwayatSingkat = Transaksi::where('id_user', Auth::id())->latest()->take(3)->get();

        return view('siswa.menu', compact('totalBukuTersedia', 'bukuDipinjamSiswa', 'riwayatSingkat'));
    }

    public function showAvailableBuku()
    {
        $bukus = Buku::where('stok_tersedia', '>', 0)->get();
        return view('siswa.buku.pinjam', compact('bukus'));
    }

    public function showBukuDipinjam()
    {
        $BukuDipinjam = 
        Transaksi::where('id_user', Auth::user()->id)
            ->get();

        return view('siswa.buku.pengembalian', compact('BukuDipinjam'));
    }

    // Handler
    public function pinjamBuku($id_buku)
    {
        $buku = Buku::findOrFail($id_buku);

        if ($buku->stok_tersedia > 0) {
            Transaksi::create([
                'id_user' => Auth::user()->id,
                'id_buku' => $id_buku,
                'tanggal_pinjam' => now(),
                'status' => 'dipinjam',
            ]);

            $buku->decrement('stok_tersedia');

            Swal::fire([
                'title' => 'Berhasil!',
                'text' => "Kamu berhasil meminjam buku $buku->judul",
                'icon' => 'success',
            ]);

            return redirect()->route('siswa.pengembalian');
        }

        Swal::fire([
            'title' => 'Gagal Pinjam',
            'theme' => 'auto',
            'text' => "Buku dengan id '$buku->id_buku' sudah gak tersedia!",
            'icon' => 'error',
        ]);
        return back();
    }

    public function kembalikanBuku($id_transaksi)
    {
        $transaksi = Transaksi::where('id_transaksi', $id_transaksi)
            ->where('id_user', Auth::user()->id)
            ->firstOrFail();

        if ($transaksi->status === 'dipinjam') {
            $transaksi->update([
                'status' => 'kembali',
                'tanggal_kembali' => now(),
            ]);

            Buku::find($transaksi->id_buku)->increment('stok_tersedia');

            Swal::fire([
                'title' => 'Xie Xie',
                'text' => 'Buku telah dikembalikan.',
                'icon' => 'success',
            ]);
        }

        return back();
    }
}
