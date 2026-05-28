@extends('layouts.app')
@section('title', 'Buat Order Baru')
@section('page-title', 'Buat Order Baru')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6" x-data="orderForm()">

    <!-- Daftar Menu (kiri) -->
    <div class="lg:col-span-2">
        <!-- Filter Kategori -->
        <div class="flex gap-2 mb-4 flex-wrap">
            <button @click="activeCategory = null"
                    :class="activeCategory === null ? 'bg-blue-600 text-white' : 'bg-white border text-gray-700'"
                    class="px-4 py-2 rounded-full text-sm font-medium">
                Semua
            </button>
            @foreach($categories as $cat)
            <button @click="activeCategory = {{ $cat->id }}"
                    :class="activeCategory === {{ $cat->id }} ? 'bg-blue-600 text-white' : 'bg-white border text-gray-700'"
                    class="px-4 py-2 rounded-full text-sm font-medium">
                {{ $cat->icon }} {{ $cat->name }}
            </button>
            @endforeach
        </div>

        <!-- Grid Produk -->
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            @foreach($categories as $category)
                @foreach($category->products->where('is_available', true) as $product)
                <div x-show="activeCategory === null || activeCategory === {{ $category->id }}"
                     @click="addItem({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})"
                     class="bg-white rounded-xl border p-3 cursor-pointer hover:border-blue-500 hover:shadow-sm transition-all select-none">
                    @if($product->image)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                             class="w-full h-28 object-cover rounded-lg mb-2">
                    @else
                        <div class="w-full h-28 bg-gray-100 rounded-lg mb-2 flex items-center justify-center text-3xl">🍽️</div>
                    @endif
                    <div class="font-medium text-sm text-gray-800 line-clamp-1">{{ $product->name }}</div>
                    <div class="text-sm text-blue-600 font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    @if($product->preparation_time)
                        <div class="text-xs text-gray-400">⏱ {{ $product->preparation_time }} mnt</div>
                    @endif
                </div>
                @endforeach
            @endforeach
        </div>
    </div>

    <!-- Keranjang Order (kanan) -->
    <div class="lg:col-span-1">
        <form action="{{ route('orders.store') }}" method="POST">
            @csrf
            <div class="bg-white rounded-xl border sticky top-4">
                <div class="p-4 border-b">
                    <h3 class="font-semibold text-gray-800">Order Baru</h3>
                </div>

                <!-- Tipe Order & Meja -->
                <div class="p-4 space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Tipe Order</label>
                        <select name="type" x-model="type" class="mt-1 w-full border rounded-lg px-3 py-2 text-sm">
                            <option value="dine_in">Dine In</option>
                            <option value="takeaway">Takeaway</option>
                            <option value="delivery">Delivery</option>
                        </select>
                    </div>

                    <div x-show="type === 'dine_in'">
                        <label class="text-sm font-medium text-gray-700">Pilih Meja</label>
                        <select name="table_id" class="mt-1 w-full border rounded-lg px-3 py-2 text-sm">
                            <option value="">-- Pilih Meja --</option>
                            @foreach($tables as $table)
                            <option value="{{ $table->id }}">
                                Meja {{ $table->name }} ({{ $table->capacity }} kursi)
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Catatan (opsional)</label>
                        <textarea name="notes" rows="2" placeholder="Alergi, permintaan khusus..."
                                  class="mt-1 w-full border rounded-lg px-3 py-2 text-sm"></textarea>
                    </div>
                </div>

                <!-- Daftar Item -->
                <div class="px-4 pb-2 max-h-64 overflow-y-auto">
                    <div x-show="items.length === 0" class="text-sm text-gray-400 py-4 text-center">
                        Klik menu untuk menambahkan item
                    </div>
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex items-center gap-2 py-2 border-b last:border-0">
                            <input type="hidden" :name="`items[${index}][product_id]`" :value="item.id">
                            <input type="hidden" :name="`items[${index}][quantity]`" :value="item.qty">
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-medium truncate" x-text="item.name"></div>
                                <div class="text-xs text-gray-500" x-text="'Rp ' + item.price.toLocaleString('id-ID')"></div>
                            </div>
                            <div class="flex items-center gap-1">
                                <button type="button" @click="decrease(index)"
                                        class="w-6 h-6 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-sm">−</button>
                                <span class="w-6 text-center text-sm font-semibold" x-text="item.qty"></span>
                                <button type="button" @click="increase(index)"
                                        class="w-6 h-6 rounded-full bg-blue-100 hover:bg-blue-200 text-blue-700 flex items-center justify-center text-sm">+</button>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Total -->
                <div class="p-4 border-t bg-gray-50 rounded-b-xl">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Subtotal</span>
                        <span x-text="'Rp ' + subtotal.toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between text-sm mb-3">
                        <span class="text-gray-600">Estimasi Pajak + Service</span>
                        <span x-text="'Rp ' + (subtotal * 0.16).toLocaleString('id-ID')"></span>
                    </div>
                    <div class="flex justify-between font-semibold text-base mb-4">
                        <span>Total Estimasi</span>
                        <span class="text-blue-600" x-text="'Rp ' + (subtotal * 1.16).toLocaleString('id-ID')"></span>
                    </div>
                    <button type="submit" :disabled="items.length === 0"
                            class="w-full bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed
                                   text-white font-semibold py-2.5 rounded-lg text-sm transition">
                        ✅ Buat Order
                    </button>
                </div>
            </div>
        </form> 
    </div>
</div>
@endsection

@push('scripts')
<script>
function orderForm() {
    return {
        items: [],
        activeCategory: null,
        type: 'dine_in',
        get subtotal() {
            return this.items.reduce((sum, i) => sum + i.price * i.qty, 0);
        },
        addItem(id, name, price) {
            const existing = this.items.find(i => i.id === id);
            if (existing) { existing.qty++; return; }
            this.items.push({ id, name, price: parseFloat(price), qty: 1 });
        },
        increase(index) { this.items[index].qty++; },
        decrease(index) {
            if (this.items[index].qty > 1) { this.items[index].qty--; }
            else { this.items.splice(index, 1); }
        }
    }
}
</script>
@endpush