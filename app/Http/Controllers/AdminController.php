<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use SweetAlert2\Laravel\Swal;

class AdminController extends Controller
{
    public function menu()
    {
        $totalBuku = Buku::count();
        $totalTransaksi = Transaksi::count();
        $totalAnggota = User::count();

        return view('admin.menu', compact('totalBuku', 'totalTransaksi', 'totalAnggota'));
    }

    // Buku
    public function showDataBuku()
    {
        $buku = Buku::all();

        return view('admin.buku.index', compact('buku'));
    }

    public function showFormCreateBuku()
    {
        return view('admin.buku.create');
    }

    public function showEditBuku($id)
    {
        $buku = Buku::find($id);
        if ($buku) {
            return view('admin.buku.edit', compact('buku'));
        }

        Swal::fire([
            'title' => 'Gagal Edit',
            'theme' => 'auto',
            'text' => "Buku dengan id '$id' tidak ditemukan!",
            'icon' => 'error',
        ]);

        return redirect()->route('admin.data_buku');
    }

    public function createBuku(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255|unique:bukus',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric',
            'stok_tersedia' => 'required|numeric',
        ]);

        Buku::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok_tersedia' => $request->stok_tersedia,
        ]);

        Swal::fire([
            'title' => 'Berhasil',
            'theme' => 'auto',
            'text' => "Buku $request->judul berhasil ditambahkan ke database!",
            'icon' => 'success',
        ]);

        return redirect()->route('admin.data_buku');
    }

    public function updateBuku(Request $request, $id)
    {
        // Validate bukunya
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok_tersedia' => 'required|numeric',
        ]);

        // Cari dulu Buku
        $buku = Buku::find($id);
        if (! $buku) {
            Swal::fire([
                'title' => 'Gagal Update',
                'theme' => 'auto',
                'text' => "Buku dengan id '$id' tidak ditemukan!",
                'icon' => 'error',
            ]);

            return redirect()->route('admin.data_buku');
        }

        // Update Buku
        $buku->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
            'stok_tersedia' => $request->stok_tersedia,
        ]);

        // Alert
        Swal::fire([
            'title' => 'Berhasil Update',
            'theme' => 'auto',
            'text' => "Buku '$buku->judul' sudah diupdate!",
            'icon' => 'success',
        ]);

        // Pentalin balik ke halaman tadi
        return redirect()->route('admin.data_buku');
    }

    public function deleteBuku($id)
    {
        // Cari dulu Buku
        $buku = Buku::find($id);
        if (! $buku) {
            Swal::fire([
                'title' => 'Gagal Delete',
                'theme' => 'auto',
                'text' => "Buku dengan id '$id' tidak ditemukan!",
                'icon' => 'error',
            ]);

            return redirect()->route('admin.data_buku');
        }

        // Delete Buku
        $buku->delete();

        // Alert
        Swal::fire([
            'title' => 'Berhasil Delete',
            'theme' => 'auto',
            'text' => "Buku '$buku->judul' sudah didelete!",
            'icon' => 'success',
        ]);

        // Pentalin balik ke halaman tadi
        return redirect()->route('admin.data_buku');
    }

    // Anggota
    public function showDataAnggota()
    {
        $anggota = User::all();

        return view('admin.anggota.index', compact('anggota'));
    }

    public function showFormCreateAnggota()
    {
        return view('admin.anggota.create');
    }

    public function showEditAnggota($id)
    {
        $errorMessage = 'Ada yang salah';
        $anggota = User::find($id);
        if ($anggota && $anggota->role === 'siswa') {
            return view('admin.anggota.edit', compact('anggota'));
        } elseif ($anggota) {
            $errorMessage = "Tidak bisa edit user dengan role '$anggota->role'!";
        } else {
            $errorMessage = "Anggota dengan id '$id' tidak ditemukan!";
        }

        Swal::fire([
            'title' => 'Gagal Edit',
            'theme' => 'auto',
            'text' => "$errorMessage",
            'icon' => 'error',
        ]);

        return redirect()->route('admin.data_anggota');
    }

    public function createAnggota(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,siswa',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Swal::fire([
            'title' => 'Berhasil',
            'theme' => 'auto',
            'text' => "Anggota $request->name berhasil ditambahkan ke database!",
            'icon' => 'success',
        ]);

        return redirect()->route('admin.data_anggota');
    }

    public function updateAnggota(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'role' => 'required|in:admin,siswa',
            'password' => 'nullable|string|min:8',
        ]);

        $anggota = User::find($id);
        if (! $anggota) {
            Swal::fire([
                'title' => 'Gagal Update',
                'theme' => 'auto',
                'text' => "Anggota dengan id '$id' tidak ditemukan!",
                'icon' => 'error',
            ]);

            return redirect()->route('admin.data_anggota');
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $anggota->update($data);

        Swal::fire([
            'title' => 'Berhasil Update',
            'theme' => 'auto',
            'text' => "Anggota '$anggota->name' sudah diupdate!",
            'icon' => 'success',
        ]);

        return redirect()->route('admin.data_anggota');
    }

    public function deleteAnggota($id)
    {
        $anggota = User::find($id);
        if (! $anggota) {
            Swal::fire([
                'title' => 'Gagal Delete',
                'theme' => 'auto',
                'text' => "Anggota dengan id '$id' tidak ditemukan!",
                'icon' => 'error',
            ]);

            return redirect()->route('admin.data_anggota');
        } elseif($anggota->id === Auth::user()->id) {
            Swal::fire([
                'title' => 'Gagal Delete',
                'theme' => 'auto',
                'text' => "Kamu sedang menggunakan akun itu kocak",
                'icon' => 'error',
            ]);

            return redirect()->route('admin.data_anggota');
        }

        $anggota->delete();

        Swal::fire([
            'title' => 'Berhasil Delete',
            'theme' => 'auto',
            'text' => "Anggota '$anggota->name' sudah didelete!",
            'icon' => 'success',
        ]);

        return redirect()->route('admin.data_anggota');
    }

    // Transaksi
    public function showDataTransaksi()
    {
        $transaksi = Transaksi::orderBy('status', 'asc')->get();
        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function showFormCreateTransaksi()
    {
        $users = User::where('role', 'siswa')->get();
        $bukus = Buku::where('stok_tersedia', '>', 0)->get();
        return view('admin.transaksi.create', compact('users', 'bukus'));
    }

    public function showEditTransaksi($id)
    {
        $transaksi = Transaksi::find($id);
        if ($transaksi) {
            $users = User::where('role', 'siswa')->get();
            $bukus = Buku::all(); // Semua buku agar buku yang sedang dipinjam tetap muncul di pilihan
            return view('admin.transaksi.edit', compact('transaksi', 'users', 'bukus'));
        }

        Swal::fire([
            'title' => 'Gagal Edit',
            'theme' => 'auto',
            'text' => "Data transaksi dengan id '$id' tidak ditemukan!",
            'icon' => 'error',
        ]);

        return redirect()->route('admin.data_transaksi');
    }

    public function createTransaksi(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_buku' => 'required|exists:bukus,id_buku',
            'tanggal_pinjam' => 'required|date',
        ]);

        $buku = Buku::find($request->id_buku);

        if ($buku->stok_tersedia <= 0) {
            Swal::fire([
                'title' => 'Stok Habis',
                'theme' => 'auto',
                'text' => "Buku '$buku->judul' sudah tidak tersedia!",
                'icon' => 'error',
            ]);
            return back();
        }

        Transaksi::create([
            'id_user' => $request->id_user,
            'id_buku' => $request->id_buku,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'dipinjam',
        ]);

        // Kurangi stok buku
        $buku->decrement('stok_tersedia');

        Swal::fire([
            'title' => 'Berhasil',
            'theme' => 'auto',
            'text' => "Transaksi berhasil dibuat dan stok buku berkurang!",
            'icon' => 'success',
        ]);

        return redirect()->route('admin.data_transaksi');
    }

    public function kembalikanBuku($id)
    {
        $transaksi = Transaksi::find($id);
        
        if (!$transaksi || $transaksi->status === 'kembali') {
            Swal::fire([
                'title' => 'Gagal',
                'theme' => 'auto',
                'text' => "Transaksi tidak ditemukan atau sudah dikembalikan!",
                'icon' => 'error',
            ]);
            return back();
        }

        $transaksi->update([
            'status' => 'kembali',
            'tanggal_kembali' => now(),
        ]);

        // Tambah stok buku kembali
        Buku::find($transaksi->id_buku)->increment('stok_tersedia');

        Swal::fire([
            'title' => 'Berhasil',
            'theme' => 'auto',
            'text' => "Buku telah dikembalikan dan stok bertambah!",
            'icon' => 'success',
        ]);

        return redirect()->route('admin.data_transaksi');
    }

    public function deleteTransaksi($id)
    {
        $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            Swal::fire([
                'title' => 'Gagal Delete',
                'theme' => 'auto',
                'text' => "Transaksi tidak ditemukan!",
                'icon' => 'error',
            ]);
            return redirect()->route('admin.data_transaksi');
        }

        // Jika dihapus saat masih "dipinjam", stok harus dikembalikan dulu
        if ($transaksi->status === 'dipinjam') {
            Buku::find($transaksi->id_buku)->increment('stok_tersedia');
        }

        $transaksi->delete();

        Swal::fire([
            'title' => 'Berhasil Delete',
            'theme' => 'auto',
            'text' => "Data transaksi dengan id '$transaksi->id' berhasil dihapus!",
            'icon' => 'success',
        ]);

        return redirect()->route('admin.data_transaksi');
    }
}
