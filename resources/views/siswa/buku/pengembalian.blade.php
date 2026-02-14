@extends('layouts.app')
@section('title', 'Buku Dipinjam')

@section('content')
<div class="w-full max-w-6xl mt-14 mx-auto px-4">
    <p class="font-medium text-heading text-6xl text-center mb-10">Riwayat Peminjaman</p>
    
    <div class="relative overflow-x-auto bg-white shadow-xs rounded-2xl border border-default">
        <table class="w-full text-sm text-left text-body">
            <thead class="text-sm text-body bg-neutral-secondary-soft border-b border-default">
                <tr>
                    <th class="px-6 py-4">Judul Buku</th>
                    <th class="px-6 py-4">Tanggal Pinjam</th>
                    <th class="px-6 py-4">Tanggal Pengembalian</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-neutral-primary">
                @forelse ($BukuDipinjam as $item)
                    <tr class="border-b border-default">
                        <td class="px-6 py-4 font-medium text-heading">{{ $item->buku->judul }}</td>
                        <td class="px-6 py-4">{{ $item->tanggal_pinjam }}</td>
                        <td class="px-6 py-4">{{ $item->tanggal_kembali }}</td>
                        <td class="px-6 py-4">
                            @if($item->status == 'dipinjam')
                                <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-full text-xs">Sedang Dipinjam</span>
                            @else
                                <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs">Sudah Kembali</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($item->status == 'dipinjam')
                                <form action="{{ route('siswa.pengembalian.proses', $item->id_transaksi) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="text-brand font-bold hover:underline">
                                        Kembalikan
                                    </button>
                                </form>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-body">Tidak ada apapun disini~</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection