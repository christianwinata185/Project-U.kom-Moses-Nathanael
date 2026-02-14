<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // Show Front-end
    public function showPinjam(Request $request) {
        return view("siswa.buku.pinjam");
    }

    public function showPengembalian(Request $request) {
        return view("siswa.buku.pengembalian");
    }
}
