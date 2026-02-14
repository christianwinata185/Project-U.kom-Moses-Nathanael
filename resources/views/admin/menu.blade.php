@extends('layouts.app')
@php
    $name = Auth::user()->name;
@endphp

@section('title', "Admin - $name")

@section('content')
    <div class="h-[calc(100vh-140px)] flex flex-col max-w-7xl mx-auto px-4 py-6">

        <div class="text-center mb-6">
            <h1 class="font-bold text-heading text-4xl">Halo, {{ $name }}!</h1>
            <p class="text-heading text-lg opacity-80">Dashboard Statistik Perpustakaan</p>
        </div>

        <div class="grid grid-cols-3 gap-4 h-24 mb-5">
            <a href="{{ route('admin.data_buku') }}"
                class="group shadow-sm bg-neutral-primary border border-default rounded-xl p-4 flex flex-col justify-center transition-all hover:bg-neutral-secondary-medium hover:scale-[1.02]">
                <span class="font-bold text-heading group-hover:text-brand">Data Buku &rarr;</span>
                <span class="text-xs text-body">Lihat Koleksi Buku</span>
            </a>
            <a href="{{ route('admin.data_transaksi') }}"
                class="group shadow-sm bg-neutral-primary border border-default rounded-xl p-4 flex flex-col justify-center transition-all hover:bg-neutral-secondary-medium hover:scale-[1.02]">
                <span class="font-bold text-heading group-hover:text-brand">Data Transaksi &rarr;</span>
                <span class="text-xs text-body">Lihat Semua Transaksi</span>
            </a>
            <a href="{{ route('admin.data_anggota') }}"
                class="group shadow-sm bg-neutral-primary border border-default rounded-xl p-4 flex flex-col justify-center transition-all hover:bg-neutral-secondary-medium hover:scale-[1.02]">
                <span class="font-bold text-heading group-hover:text-brand">Data Anggota &rarr;</span>
                <span class="text-xs text-body">Lihat Semua Anggota</span>
            </a>
        </div>

        <div class="flex-1 min-h-0 grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="flex flex-col gap-4">
                <div
                    class="flex-1 bg-neutral-primary border border-default rounded-2xl p-4 flex items-center gap-4 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-blue-400 group cursor-default">
                    <div
                        class="p-3 bg-blue-100 text-blue-600 rounded-xl dark:bg-blue-900/30 dark:text-blue-400 transition-transform group-hover:rotate-6">
                        <svg class="w-9 h-10" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M6 2a2 2 0 0 0-2 2v15a3 3 0 0 0 3 3h12a1 1 0 1 0 0-2h-2v-2h2a1 1 0 0 0 1-1V4a2 2 0 0 0-2-2h-8v16h5v2H7a1 1 0 1 1 0-2h1V2H6Z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <p
                                class="text-xl font-semibold text-body uppercase tracking-wider transition-colors group-hover:text-blue-600">
                                Total Buku</p>
                            <span class="relative flex h-4 w-4">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-blue-500"></span>
                            </span>
                        </div>
                        <h3 class="text-3xl font-bold text-heading leading-tight">{{ $totalBuku }}</h3>
                    </div>
                </div>

                <div
                    class="flex-1 bg-neutral-primary border border-default rounded-2xl p-4 flex items-center gap-4 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-green-400 group cursor-default">
                    <div
                        class="p-3 bg-green-100 text-green-600 rounded-xl dark:bg-green-900/30 dark:text-green-400 transition-transform group-hover:rotate-6">
                        <svg class="w-9 h-10" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M7 6a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2h-2v-4a3 3 0 0 0-3-3H7V6Z" />
                            <path
                                d="M2 11a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-7Zm7.5 1a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <p
                                class="text-xl font-semibold text-body uppercase tracking-wider transition-colors group-hover:text-green-600">
                                Transaksi</p>
                            <span class="relative flex h-4 w-4">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-green-500"></span>
                            </span>
                        </div>
                        <h3 class="text-3xl font-bold text-heading leading-tight">{{ $totalTransaksi }}</h3>
                    </div>
                </div>

                <div
                    class="flex-1 bg-neutral-primary border border-default rounded-2xl p-4 flex items-center gap-4 shadow-sm transition-all duration-300 hover:scale-[1.02] hover:shadow-md hover:border-purple-400 group cursor-default">
                    <div
                        class="p-3 bg-purple-100 text-purple-600 rounded-xl dark:bg-purple-900/30 dark:text-purple-400 transition-transform group-hover:rotate-6">
                        <svg class="w-9 h-10" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4h-4Z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <p
                                class="text-xl font-semibold text-body uppercase tracking-wider transition-colors group-hover:text-purple-600">
                                Anggota</p>
                            <span class="relative flex h-4 w-4">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-purple-500"></span>
                            </span>
                        </div>
                        <h3 class="text-3xl font-bold text-heading leading-tight">{{ $totalAnggota }}</h3>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 bg-neutral-primary border border-default rounded-2xl p-6 shadow-sm flex flex-col">
                <h3 class="text-lg font-bold text-heading mb-4">Grafik Data</h3>
                <div class="flex-1 relative min-h-0">
                    <canvas id="adminChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('adminChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Buku', 'Transaksi', 'Anggota'],
                datasets: [{
                    data: [{{ $totalBuku }}, {{ $totalTransaksi }}, {{ $totalAnggota }}],
                    backgroundColor: ['#3b82f6', '#22c55e', '#a855f7'],
                    borderRadius: 10,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
@endsection
