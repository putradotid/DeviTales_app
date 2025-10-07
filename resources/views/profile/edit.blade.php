@extends('layouts.app') {{-- pastikan layout utama disimpan di resources/views/layouts/app.blade.php --}}

@section('content')
<div class="container mx-auto px-6 py-10">
    <h1 class="text-2xl font-semibold text-gray-800 mb-6">Edit Profile</h1>

    {{-- Notifikasi sukses --}}
    @if (session('status') === 'profile-updated')
        <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-700 rounded-md">
            Profile berhasil diperbarui!
        </div>
    @endif

    {{-- Form Update Profile --}}
    <form method="POST" action="{{ route('profile.update') }}" class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
        @csrf
        @method('patch')

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('name')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @error('email')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between mt-6">
            <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>

    {{-- Hapus Akun --}}
    <div class="mt-10 bg-white p-6 rounded-xl shadow-md border border-gray-100">
        <h2 class="text-lg font-semibold text-gray-800 mb-2">Hapus Akun</h2>
        <p class="text-sm text-gray-600 mb-4">Setelah akun dihapus, semua data akan hilang secara permanen.</p>

        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('delete')

            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Masukkan Password</label>
                <input type="password" name="password" id="password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-red-500"
                    placeholder="Password Anda">
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition">
                Hapus Akun
            </button>
        </form>
    </div>
</div>
@endsection
