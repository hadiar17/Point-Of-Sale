@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna: ' . $user->name)

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-xl border p-6">
        <form action="{{ route('users.update', $user) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm @error('name') border-red-400 @enderror">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm @error('email') border-red-400 @enderror">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
                <select name="role" class="w-full border rounded-lg px-3 py-2 text-sm">
                    @foreach($roles as $role)
                    <option value="{{ $role->name }}"
                        {{ old('role', $user->getRoleNames()->first()) === $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="border rounded-xl p-4 bg-gray-50">
                <p class="text-sm font-medium text-gray-700 mb-3">Ganti Password</p>
                <p class="text-xs text-gray-400 mb-3">Kosongkan jika tidak ingin mengubah password.</p>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Password Baru</label>
                        <input type="password" name="password"
                               class="w-full border rounded-lg px-3 py-2 text-sm @error('password') border-red-400 @enderror"
                               placeholder="Minimal 8 karakter">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm text-gray-600 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation"
                               class="w-full border rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" id="is_active"
                       {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                       class="w-4 h-4 text-blue-600 rounded"
                       {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                <label for="is_active" class="text-sm font-medium text-gray-700">
                    Akun Aktif
                    @if($user->id === auth()->id())
                    <span class="text-xs text-gray-400">(tidak bisa menonaktifkan akun sendiri)</span>
                    @endif
                </label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
                    Simpan Perubahan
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