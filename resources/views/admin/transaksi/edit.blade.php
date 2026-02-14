@extends('layouts.app')
@section('title', "Edit Transaksi - #$transaksi->id_transaksi")

@section('content')
    <form action="{{ route('admin.update_transaksi', $transaksi->id_transaksi) }}" method="post"
        class="max-w-sm mx-auto mt-5 p-5 py-5 rounded-2xl bg-white/70 dark:bg-gray-600/70 border border-default">
        @csrf
        @method('PUT')
        <h1 class="text-heading text-4xl font-bold text-center my-10">Edit Transaksi #{{ $transaksi->id_transaksi }}</h1>

        <label for="id_user" class="block mb-2.5 text-sm font-medium text-heading">Anggota</label>
        @error('id_user')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-4">
            <span class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </span>
            <select id="id_user" name="id_user"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm focus:ring-brand focus:border-brand" required>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ old('id_user', $transaksi->id_user) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <label for="id_buku" class="block mb-2.5 text-sm font-medium text-heading">Buku</label>
        @error('id_buku')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-4">
            <span class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </span>
            <select id="id_buku" name="id_buku"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm focus:ring-brand focus:border-brand" required>
                @foreach ($bukus as $buku)
                    <option value="{{ $buku->id_buku }}" {{ old('id_buku', $transaksi->id_buku) == $buku->id_buku ? 'selected' : '' }}>
                        {{ $buku->judul }}
                    </option>
                @endforeach
            </select>
        </div>

        <label for="tanggal_pinjam" class="block mb-2.5 text-sm font-medium text-heading">Tanggal Pinjam</label>
        @error('tanggal_pinjam')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-4">
            <span class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </span>
            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $transaksi->tanggal_pinjam) }}"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm focus:ring-brand focus:border-brand" required>
        </div>

        <label for="status" class="block mb-2.5 text-sm font-medium text-heading">Status</label>
        @error('status')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-6">
            <span class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </span>
            <select id="status" name="status"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm focus:ring-brand focus:border-brand">
                <option value="dipinjam" {{ old('status', $transaksi->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="kembali" {{ old('status', $transaksi->status) == 'kembali' ? 'selected' : '' }}>Kembali</option>
            </select>
        </div>

        <div class="flex justify-center shadow-xs rounded-base mt-5 gap-4">
            <button type="submit"
                class="w-full max-w-xl text-white bg-brand hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium rounded-base text-sm px-4 py-2.5 focus:outline-none">
                Simpan Update
            </button>
            <a href="{{ route('admin.data_transaksi') }}"
                class="w-full max-w-xl text-center text-white bg-danger hover:bg-danger-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium rounded-base text-sm px-4 py-2.5">
                Cancel
            </a>
        </div>
    </form>
@endsection