@extends('layouts.app')
@section('title', 'Data Buku')

@section('content')
    <div class="w-4xl mt-14 mx-auto">
        <p class="font-medium text-heading text-6xl text-center">Data Buku</p>
        <div class="flex justify-end mb-4">
            <a href="{{ route('admin.create_buku') }}"
                class="text-white bg-brand hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium rounded-full text-sm px-6 py-2.5 focus:outline-none inline-block">
                + Tambah Buku
            </a>
        </div>
        <div
            class="relative overflow-x-auto custom-scrollbar bg-neutral-primary-soft shadow-xs rounded-base border border-default">
            <table class="w-full text-sm text-left rtl:text-right text-body">
                <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Id
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Judul
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Penulis
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Penerbit
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Tahun Terbit
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Stok Tersedia
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($buku as $b)
                        <tr class="bg-neutral-primary border-b border-default">
                            <td class="px-6 py-4">
                                {{ $b->id_buku }}
                            </td>
                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                {{ $b->judul }}
                            </th>
                            <td class="px-6 py-4">
                                {{ $b->penulis }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $b->penerbit }}
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="text-amber-600 dark:text-amber-400 bg-amber-100 dark:bg-amber-900/30 px-3 py-1 rounded-full">
                                    {{ $b->tahun_terbit }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if ($b->stok_tersedia > 10)
                                    <span
                                        class="text-green-600 dark:text-green-400 bg-green-100 dark:bg-green-900/30 px-3 py-1 rounded-full">
                                        {{ Number::format($b->stok_tersedia, locale: 'en') }}
                                    </span>
                                @elseif($b->stok_tersedia > 0)
                                    <span
                                        class="text-amber-600 dark:text-amber-400 bg-amber-100 dark:bg-amber-900/30 px-3 py-1 rounded-full">
                                        {{ Number::format($b->stok_tersedia, locale: 'en') }}
                                    </span>
                                @else
                                    <span
                                        class="text-red-600 dark:text-red-400 bg-red-100 dark:bg-red-900/30 px-3 py-1 rounded-full">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.edit_buku', $b->id_buku) }}"
                                    class="text-blue-600 dark:text-blue-200 hover:underline">Edit</a>
                                <form action="{{ route('admin.delete_buku', $b->id_buku) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-danger dark:text-red-300 hover:underline">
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
