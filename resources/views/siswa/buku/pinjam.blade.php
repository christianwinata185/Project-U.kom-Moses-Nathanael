@extends('layouts.app')
@section('title', 'Pinjam Buku')

@section('content')
<div class="w-full max-w-6xl mt-14 mx-auto px-4">
    <p class="font-medium text-heading text-6xl text-center mb-10">{{ $bukus->count() }} Buku Tersedia</p>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 justify-center justify-items-center">
        @foreach ($bukus as $b)
            <div class="bg-neutral-secondary border border-default rounded-2xl p-6 shadow-sm flex flex-col justify-between w-full max-w-sm">
                <div>
                    <div class="flex gap-2">
                        <h3 class="text-xl font-bold text-heading leading-tight">{{ $b->judul }}</h3>
                        <h3 class="text-xl font-bold text-heading leading-tight">({{ $b->tahun_terbit }})</h3>
                    </div>
                    <p class="text-sm text-body mt-2">Penulis: {{ $b->penulis }}</p>
                    <p class="text-sm text-body mt-2">Penerbit: {{ $b->penerbit }}</p>
                    
                    <div class="mt-4 flex items-center gap-2">
                        @if($b->stok_tersedia > 3)
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand dark:bg-fg-brand-subtle opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-brand dark:bg-fg-brand-subtle"></span>
                        </span>
                            <p class="text-md text-brand dark:text-fg-brand-subtle font-semibold uppercase tracking-wider">Stok: {{ Number::format($b->stok_tersedia, locale: 'en') }}</p>
                        @else
                                                <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-500 dark:bg-amber-200 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500 dark:bg-amber-200"></span>
                        </span>
                            <p class="text-md text-amber-500 dark:text-amber-200 font-semibold uppercase tracking-wider">Stok: {{ Number::format($b->stok_tersedia, locale: 'en') }}</p>
                        @endif
                    </div>
                </div>

                <form action="{{ route('siswa.pinjam.proses', $b->id_buku) }}" method="POST" class="mt-8">
                    @csrf
                    <button type="submit" 
                        class="w-full text-white bg-brand  hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium font-medium rounded-full text-sm px-4 py-3 transition-all transform hover:scale-[1.02] active:scale-95">
                        Pinjam Buku
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection