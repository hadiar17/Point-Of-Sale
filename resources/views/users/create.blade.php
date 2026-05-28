@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna Baru')

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-xl border p-6">
        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm @error('name') border-red-400 @enderror"
                       placeholder="Nama lengkap pengguna">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm @error('email') border-red-400 @enderror"
                       placeholder="email@contoh.com">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm"
                       placeholder="08xxxxxxxxxx">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                <select name="role" class="w-full border rounded-lg px-3 py-2 text-sm @error('role') border-red-400 @enderror">
                    <option value="">-- Pilih Role --</option>
                    @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                    @endforeach
                </select>
                @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                <div class="mt-1 text-xs text-gray-400 space-y-0.5">
                    <p>• <strong>Admin</strong>: Akses penuh ke semua fitur</p>
                    <p>• <strong>Owner</strong>: Hanya bisa melihat laporan dan data</p>
                    <p>• <strong>Kasir</strong>: Buat order, proses pembayaran</p>
                    <p>• <strong>Waiter</strong>: Buat dan kelola order</p>
                    <p>• <strong>Dapur</strong>: Hanya akses Kitchen Display System</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                <input type="password" name="password"
                       class="w-full border rounded-lg px-3 py-2 text-sm @error('password') border-red-400 @enderror"
                       placeholder="Minimal 8 karakter">
                @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                <input type="password" name="password_confirmation"
                       class="w-full border rounded-lg px-3 py-2 text-sm"
                       placeholder="Ulangi password">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
                    Simpan
                </button>
                <a href="{{ route('users.index') }}"
                   class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection