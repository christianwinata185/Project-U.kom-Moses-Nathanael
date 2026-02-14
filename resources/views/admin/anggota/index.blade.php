@extends('layouts.app')
@section('title', 'Data Anggota')

@section('content')
    <div class="w-4xl mt-14 mx-auto">
        <p class="font-medium text-heading text-6xl text-center">Data Anggota</p>
        <div class="flex justify-end mb-4">
            <a href="{{ route('admin.create_anggota') }}"
                class="text-white bg-brand hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium rounded-full text-sm px-6 py-2.5 focus:outline-none inline-block">
                + Tambah Anggota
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
                            Name
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Email
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Password
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Role
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($anggota as $a)
                        <tr class="bg-neutral-primary border-b border-default">
                            <td class="px-6 py-4">
                                {{ $a->id }}
                            </td>
                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                {{ $a->name }}
                            </th>
                            <td class="px-6 py-4">
                                {{ $a->email }}
                            </td>
                            <td class="px-6 py-4">
                                *REDACTED*
                            </td>
                            <td class="px-6 py-4">
                                @if ($a->role and $a->role === "admin")
                                    <span
                                        class="text-red-600 dark:text-red-400 bg-red-100 dark:red-green-900/30 px-3 py-1 rounded-full">
                                        {{ $a->role }}
                                    </span>
                                @elseif($a->role)
                                    <span
                                        class="text-green-600 dark:text-green-400 bg-green-100 dark:bg-green-900/30 px-3 py-1 rounded-full">
                                        {{ $a->role }}
                                    </span>
                                @else
                                    <span
                                        class="text-red-600 dark:text-red-400 bg-red-100 dark:bg-red-900/30 px-3 py-1 rounded-full">
                                        Tidak ada
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('admin.edit_anggota', $a->id) }}"
                                    class="text-blue-600 dark:text-blue-200 hover:underline">Edit</a>
                                <form action="{{ route('admin.delete_anggota', $a->id) }}" method="POST" class="inline">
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
