@extends('layouts.app')
@section('page-title', 'Pengaturan Sistem')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('settings.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Informasi Cafe -->
        <div class="bg-white rounded-xl border p-5">
            <h3 class="font-semibold text-gray-800 mb-4">Informasi Cafe</h3>
            <div class="space-y-4">
                @foreach([
                    ['key' => 'cafe_name', 'label' => 'Nama Cafe'],
                    ['key' => 'cafe_address', 'label' => 'Alamat'],
                    ['key' => 'cafe_phone', 'label' => 'Telepon'],
                    ['key' => 'cafe_email', 'label' => 'Email'],
                ] as $field)
                <div>
                    <label class="text-sm font-medium text-gray-700">{{ $field['label'] }}</label>
                    <input type="text" name="{{ $field['key'] }}"
                           value="{{ \App\Models\Setting::getValue($field['key']) }}"
                           class="mt-1 w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                @endforeach
            </div>
        </div>

        <!-- Keuangan -->
        <div class="bg-white rounded-xl border p-5">
            <h3 class="font-semibold text-gray-800 mb-4">Keuangan & Pajak</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-700">Pajak PPN (%)</label>
                    <input type="number" name="tax_percentage"
                           value="{{ \App\Models\Setting::getValue('tax_percentage', 11) }}"
                           min="0" max="100"
                           class="mt-1 w-full border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Service Charge (%)</label>
                    <input type="number" name="service_charge"
                           value="{{ \App\Models\Setting::getValue('service_charge', 5) }}"
                           min="0" max="100"
                           class="mt-1 w-full border rounded-lg px-3 py-2 text-sm">
                </div>
            </div>
        </div>

        <!-- Struk -->
        <div class="bg-white rounded-xl border p-5">
            <h3 class="font-semibold text-gray-800 mb-4">Struk</h3>
            <div>
                <label class="text-sm font-medium text-gray-700">Footer Struk</label>
                <textarea name="receipt_footer" rows="3"
                          class="mt-1 w-full border rounded-lg px-3 py-2 text-sm">{{ \App\Models\Setting::getValue('receipt_footer') }}</textarea>
            </div>
        </div>

        <button type="submit"
                class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg text-sm">
            Simpan Pengaturan
        </button>
    </form>
</div>
@endsection