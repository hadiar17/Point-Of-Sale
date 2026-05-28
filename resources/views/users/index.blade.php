{{-- =====================================================
     resources/views/users/index.blade.php
     ===================================================== --}}
@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="flex justify-between mb-5">
    <p class="text-sm text-gray-500">Total: {{ $users->total() }} pengguna</p>
    <a href="{{ route('users.create') }}"
       class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
        + Tambah Pengguna
    </a>
</div>

<div class="bg-white rounded-xl border overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Nama</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Email</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Telepon</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Role</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="text-center px-4 py-3 font-medium text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <span class="font-medium text-gray-800">{{ $user->name }}</span>
                        @if($user->id === auth()->id())
                            <span class="text-xs bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded">Anda</span>
                        @endif
                    </div>
                </td>
                <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                <td class="px-4 py-3 text-gray-600">{{ $user->phone ?? '-' }}</td>
                <td class="px-4 py-3 text-center">
                    @foreach($user->getRoleNames() as $role)
                    @php
                        $rc = ['admin'=>'bg-red-100 text-red-700','owner'=>'bg-purple-100 text-purple-700','kasir'=>'bg-blue-100 text-blue-700','waiter'=>'bg-teal-100 text-teal-700','dapur'=>'bg-orange-100 text-orange-700'];
                    @endphp
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $rc[$role] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ ucfirst($role) }}
                    </span>
                    @endforeach
                </td>
                <td class="px-4 py-3 text-center">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-center">
                    <div class="flex items-center justify-center gap-2">
                        <a href="{{ route('users.edit', $user) }}"
                           class="text-blue-600 hover:underline text-xs">Edit</a>
                        @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('users.destroy', $user) }}"
                              onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-xs">Hapus</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada pengguna.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection