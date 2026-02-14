@extends('layouts.app')
@section('title', "Edit Anggota - $anggota->name")

@section('content')
    <form action="{{ route('admin.update_anggota', $anggota->id) }}" method="post"
        class="max-w-sm mx-auto mt-5 p-5 py-5 rounded-2xl bg-white/70 dark:bg-gray-600/70 border border-default">
        @csrf
        @method('PUT')
        <h1 class="text-heading text-4xl font-bold text-center my-10">{{ $anggota->id }} - {{ $anggota->name }}</h1>

        <label for="name" class="block mb-2.5 text-sm font-medium text-heading">Nama Lengkap</label>
        @error('name')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-4">
            <span class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </span>
            <input type="text" id="name" name="name" value="{{ old('name', $anggota->name) }}"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm focus:ring-brand focus:border-brand"
                required>
        </div>

        <label for="email" class="block mb-2.5 text-sm font-medium text-heading">Email</label>
        @error('email')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-4">
            <span class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </span>
            <input type="email" id="email" name="email" value="{{ old('email', $anggota->email) }}"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm focus:ring-brand focus:border-brand"
                required>
        </div>

        <label for="role" class="block mb-2.5 text-sm font-medium text-heading">Role</label>
        @error('role')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-4">
            <span class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </span>
            <select id="role" name="role"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm focus:ring-brand focus:border-brand">
                <option value="siswa" {{ old('role', $anggota->role) == 'siswa' ? 'selected' : '' }}>Siswa</option>
                <option value="admin" {{ old('role', $anggota->role) == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <label for="password" class="block mb-2.5 text-sm font-medium text-heading">Password (Kosongkan jika tidak diganti)</label>
        @error('password')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500 font-medium">{{ $message }}</p>
        @enderror
        <div class="flex shadow-xs rounded-base mb-6">
            <span class="inline-flex items-center px-3 text-sm text-body bg-neutral-tertiary border rounded-e-0 border-default-medium border-e-0 rounded-s-base">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 10-8 0v4h8z"></path>
                </svg>
            </span>
            <input type="password" id="password" name="password"
                class="rounded-none rounded-e-base block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm focus:ring-brand focus:border-brand"
                placeholder="xxxxxxxxxx">
        </div>

        <div class="flex justify-center shadow-xs rounded-base mt-5 gap-4">
            <button type="submit"
                class="w-full max-w-xl text-white bg-brand hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium rounded-base text-sm px-4 py-2.5 focus:outline-none">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.data_anggota') }}"
                class="w-full max-w-xl text-center text-white bg-danger hover:bg-danger-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium rounded-base text-sm px-4 py-2.5">
                Cancel
            </a>
        </div>
    </form>
@endsection