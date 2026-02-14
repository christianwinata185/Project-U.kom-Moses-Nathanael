@extends('layouts.app')

@section('title', 'Dashboard Siswa - ' . Auth::user()->name)

@section('content')
    <div class="h-[calc(100vh-140px)] flex flex-col max-w-7xl mx-auto px-4 py-6">

        <div class="text-center mb-6">
            <h1 class="font-bold text-heading text-4xl">Halo, {{ Auth::user()->name }}!</h1>
            <p class="text-heading text-lg opacity-80">Selamat datang di Perpustakaan Digital</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div
                class="flex-1 bg-neutral-primary border border-default rounded-2xl p-4 flex items-center gap-4 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-blue-400 group cursor-default">
                <div
                    class="p-3 bg-blue-100 text-blue-600 rounded-xl dark:bg-blue-900/30 dark:text-blue-400 transition-transform group-hover:rotate-6">
                    <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M6 2a2 2 0 0 0-2 2v15a3 3 0 0 0 3 3h12a1 1 0 1 0 0-2h-2v-2h2a1 1 0 0 0 1-1V4a2 2 0 0 0-2-2h-8v16h5v2H7a1 1 0 1 1 0-2h1V2H6Z" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <p
                            class="text-xl font-semibold text-body uppercase tracking-wider transition-colors group-hover:text-blue-600">
                            Buku Tersedia</p>
                        <span class="relative flex h-4 w-4">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-4 w-4 bg-blue-500"></span>
                        </span>
                    </div>
                    <h3 class="text-3xl font-bold text-heading leading-tight">{{ $totalBukuTersedia }}</h3>
                </div>
            </div>
            
            <div
                class="flex-1 bg-neutral-primary border border-default rounded-2xl p-4 flex items-center gap-4 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-orange-400 group cursor-default">
                <div
                    class="p-3 bg-orange-100 text-orange-600 rounded-xl dark:bg-orange-900/30 dark:text-orange-400 transition-transform group-hover:rotate-6">
                    <svg class="w-14 h-14" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M6 2a2 2 0 0 0-2 2v15a3 3 0 0 0 3 3h12a1 1 0 1 0 0-2h-2v-2h2a1 1 0 0 0 1-1V4a2 2 0 0 0-2-2h-8v16h5v2H7a1 1 0 1 1 0-2h1V2H6Z" />
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <p
                            class="text-xl font-semibold text-body uppercase tracking-wider transition-colors group-hover:text-orange-600">
                            Kamu Pinjam</p>
                        <span class="relative flex h-4 w-4">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-4 w-4 bg-orange-500"></span>
                        </span>
                    </div>
                    <h3 class="text-3xl font-bold text-heading leading-tight">{{ $bukuDipinjamSiswa }}</h3>
                </div>
            </div>
        </div>

        <div class="flex-1 min-h-0 grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <a href="{{ route('siswa.pinjam') }}"
                class="group relative overflow-hidden bg-neutral-primary border border-default rounded-2xl p-6 transition-all hover:bg-neutral-secondary-medium hover:border-brand hover:scale-[1.02] flex flex-col justify-between">
                <div>
                    <h5 class="text-2xl font-bold text-heading group-hover:text-brand">Peminjaman Buku</h5>
                    <p class="text-sm text-body mt-2">Pinjam buku baru terkini dan terdata satu dipastikan pintar.</p>
                </div>
                <div class="flex justify-end mt-4">
                    <span class="text-brand font-bold text-lg group-hover:translate-x-2 transition-transform">Mulai Pinjam
                        &rarr;</span>
                </div>
            </a>

            <a href="{{ route('siswa.pengembalian') }}"
                class="group relative overflow-hidden bg-neutral-primary border border-default rounded-2xl p-6 transition-all hover:bg-neutral-secondary-medium hover:border-brand hover:scale-[1.02] flex flex-col justify-between">
                <div>
                    <h5 class="text-2xl font-bold text-heading group-hover:text-brand">Pengembalian</h5>
                    <p class="text-sm text-body mt-2">Kembalikan buku yang sudah selesai dibaca.</p>
                </div>
                <div class="flex justify-end mt-4">
                    <span class="text-brand font-bold text-lg group-hover:translate-x-2 transition-transform">Kembalikan
                        &rarr;</span>
                </div>
            </a>

            @if (Auth::user()->role === 'admin')
                <a href="{{ route('admin.index') }}"
                    class="group border-2 border-dashed border-brand/30 rounded-2xl p-6 flex flex-col items-center justify-center text-center transition-all hover:bg-brand/5 hover:border-brand">
                    <svg class="w-10 h-10 text-brand mb-2" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M10 2a3 3 0 0 0-3 3v1H5a3 3 0 0 0-3 3v2.382l1.447.723... (kode svg admin)" />
                    </svg>
                    <h5 class="text-xl font-bold text-brand">Admin Panel</h5>
                    <p class="text-xs text-body opacity-70">Akses kontrol penuh</p>
                </a>
            @else
                <div
                    class="bg-neutral-secondary-subtle border border-default border-dashed rounded-2xl p-6 flex flex-col items-center justify-center text-center opacity-60">
                    <p class="text-sm text-body font-medium italic">"Copyright Ying n' Yang (2006-2025), All Right Reserved."</p>
                </div>
            @endif
        </div>
    </div>
@endsection
