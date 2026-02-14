@extends('layouts.app')
@section('title', 'Tambah Buku')

@section('content')
    <form action="{{ route('admin.create_buku') }}" method="post"
        class="max-w-sm mx-auto mt-5 p-5 py-5 rounded-2xl bg-white/70 dark:bg-gray-600/70">
        @csrf
        <h1 class="text-heading text-4xl font-bold text-center my-10">Tambah Buku Baru</h1>

        <label for="judul" class="block mb-2.5 text-sm font-medium text-heading">Judul Buku</label>
        @error('judul')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-4">
            <span
                class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                    </path>
                </svg>
            </span>
            <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand placeholder:text-body"
                placeholder="Laskar Pelangi" required>
        </div>

        <label for="penulis" class="block mb-2.5 text-sm font-medium text-heading">Penulis</label>
        @error('penulis')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-4">
            <span
                class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </span>
            <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand placeholder:text-body"
                placeholder="Andrea Hirata" required>
        </div>

        <label for="penerbit" class="block mb-2.5 text-sm font-medium text-heading">Penerbit</label>
        @error('penerbit')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-4">
            <span
                class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                    </path>
                </svg>
            </span>
            <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand placeholder:text-body"
                placeholder="Bentang Pustaka" required>
        </div>

        <label for="tahun_terbit" class="block mb-2.5 text-sm font-medium text-heading">Tahun Terbit</label>
        @error('tahun_terbit')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-4">
            <span
                class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </span>
            <input type="number" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', date('Y')) }}"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand placeholder:text-body"
                placeholder="2005" required>
        </div>

        <label for="stok" class="block mb-2.5 text-sm font-medium text-heading">Stok Tersedia</label>
        @error('stok')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-6">
            <span
                class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
            </span>
            <input type="number" id="stok" name="stok_tersedia" value="{{ old('stok', 0) }}"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand placeholder:text-body"
                placeholder="10" required>
        </div>

        <div class="flex justify-center shadow-xs rounded-base mt-5 gap-4">
            <button type="submit"
                class="w-full max-w-xl text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Simpan
                Buku</button>
            <a href="{{ route('admin.data_buku') }}"
                class="w-full max-w-xl text-center text-white bg-danger hover:bg-danger-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium rounded-base text-sm px-4 py-2.5">
                Cancel
            </a>
        </div>
    </form>
@endsection
