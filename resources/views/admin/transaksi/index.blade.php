@extends('layouts.app')
@section('title', 'Data Transaksi')

@section('content')
    <div class="w-full max-w-6xl mt-14 mx-auto px-4">
        <p class="font-medium text-heading text-6xl text-center">Data Transaksi</p>
        <div class="flex justify-end mb-4">
            <a href="{{ route('admin.create_transaksi') }}"
                class="text-white bg-brand hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium rounded-full text-sm px-6 py-2.5 focus:outline-none inline-block">
                + Tambah Pinjam Buku
            </a>
        </div>
        <div class="relative overflow-x-auto custom-scrollbar bg-neutral-primary-soft shadow-xs rounded-base border border-default">
            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">Id</th>
                        <th scope="col" class="px-6 py-3 font-medium">Nama Anggota</th>
                        <th scope="col" class="px-6 py-3 font-medium">Judul Buku</th>
                        <th scope="col" class="px-6 py-3 font-medium">Tgl Pinjam</th>
                        <th scope="col" class="px-6 py-3 font-medium">Tgl Kembali</th>
                        <th scope="col" class="px-6 py-3 font-medium">Status</th>
                        <th scope="col" class="px-6 py-3 font-medium text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksi as $t)
                        <tr class="bg-neutral-primary border-b border-default">
                            <td class="px-6 py-4">{{ $t->id_transaksi }}</td>
                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                {{ $t->user->name }}
                            </th>
                            <td class="px-6 py-4 font-medium text-heading">{{ $t->buku->judul }}</td>
                            <td class="px-6 py-4">{{ $t->tanggal_pinjam }}</td>
                            <td class="px-6 py-4">{{ $t->tanggal_kembali ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @if ($t->status === 'dipinjam')
                                    <span class="text-orange-600 bg-orange-100 px-3 py-1 rounded-full text-xs">
                                        {{ $t->status }}
                                    </span>
                                @else
                                    <span class="text-green-600 bg-green-100 px-3 py-1 rounded-full text-xs">
                                        {{ $t->status }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center flex justify-center gap-3">
                                @if ($t->status === 'dipinjam')
                                    <form action="{{ route('admin.kembalikan_buku', $t->id_transaksi) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-brand hover:underline font-medium">
                                            Kembalikan
                                        </button>
                                    </form>
                                @endif
                                
                                <form action="{{ route('admin.hapus_transaksi', $t->id_transaksi) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-danger hover:underline">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection