@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 p-6">

<form action="{{ route('sales.store') }}" method="POST"
      class="max-w-7xl mx-auto grid grid-cols-12 gap-6">
@csrf

<div class="col-span-12 lg:col-span-8 bg-white rounded-3xl shadow-xl p-6">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Point of Sale</h2>
            <p class="text-slate-500 text-sm">sistem kasir penjualan bibit padi</p>
        </div>

        <span class="text-slate-400 text-sm">
            {{ now()->format('d M Y • H:i') }}
        </span>
    </div>

    <div id="items" class="space-y-4">
        <div class="grid grid-cols-12 gap-4 items-center bg-slate-50 p-4 rounded-2xl item-row">

            <select name="items[0][product_id]"
                    class="col-span-5 p-3 border rounded-xl product-select"
                    onchange="updateRow(this)">
                <option value="">pilih Produk</option>
                @foreach($products as $product)
                <option value="{{ $product->id }}"
                        data-price="{{ $product->price }}">
                    {{ $product->name }} — Rp {{ number_format($product->price) }}
                </option>
                @endforeach
            </select>

            <div class="col-span-2 text-slate-700 font-semibold price">
                Rp 0
            </div>

            <input type="number"
                   name="items[0][quantity]"
                   class="col-span-2 p-3 border rounded-xl quantity"
                   min="1"
                   placeholder="Qty"
                   oninput="updateRow(this)">

            <div class="col-span-2 font-bold text-emerald-600 subtotal">
                Rp 0
            </div>

            <button type="button" onclick="removeRow(this)"
                    class="col-span-1 text-slate-400 hover:text-red-500">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
    </div>

    <button type="button" onclick="addItem()"
            class="mt-6 inline-flex items-center gap-3
                   bg-indigo-600 hover:bg-indigo-700
                   text-white px-6 py-3 rounded-xl shadow">
        <i class="fa-solid fa-plus"></i>
        tambah item
    </button>

</div>

<div class="col-span-12 lg:col-span-4 bg-white rounded-3xl shadow-xl p-6 flex flex-col">

    <h3 class="text-xl font-semibold text-slate-800 mb-4">Total Pesanan</h3>

    <div class="flex-1 space-y-4">
        <div class="flex justify-between text-slate-600">
            <span>Items</span>
            <span id="itemCount">0</span>
        </div>

        <div class="flex justify-between text-slate-600">
            <span>Subtotal</span>
            <span id="subtotalText">Rp 0</span>
        </div>

        <div class="border-t pt-4 flex justify-between items-center">
            <span class="text-lg font-semibold">Total</span>
            <span id="grandTotal"
                  class="text-3xl font-bold text-emerald-600">
                Rp 0
            </span>
        </div>
    </div>

    <button class="mt-6 bg-emerald-600 hover:bg-emerald-700
                   text-white py-4 rounded-2xl text-lg font-semibold shadow">
        <i class="fa-solid fa-floppy-disk"></i>
        Simpan & Cetak
    </button>

    <a href="{{ route('sales.index') }}"
       class="mt-3 text-center text-slate-500 hover:text-slate-700">
        Cancel Transaction
    </a>

</div>

</form>
</div>

<script>
let index = 1;

function addItem() {
    const html = `
    <div class="grid grid-cols-12 gap-4 items-center bg-slate-50 p-4 rounded-2xl item-row">
        <select name="items[${index}][product_id]"
                class="col-span-5 p-3 border rounded-xl product-select"
                onchange="updateRow(this)">
            <option value="">Select Product</option>
            @foreach($products as $product)
            <option value="{{ $product->id }}"
                    data-price="{{ $product->price }}">
                {{ $product->name }} — Rp {{ number_format($product->price) }}
            </option>
            @endforeach
        </select>

        <div class="col-span-2 font-semibold price">Rp 0</div>

        <input type="number"
               name="items[${index}][quantity]"
               class="col-span-2 p-3 border rounded-xl quantity"
               min="1"
               oninput="updateRow(this)">

        <div class="col-span-2 font-bold text-emerald-600 subtotal">Rp 0</div>

        <button type="button" onclick="removeRow(this)"
                class="col-span-1 text-slate-400 hover:text-red-500">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>`;
    document.getElementById('items').insertAdjacentHTML('beforeend', html);
    index++;
}

function updateRow(el) {
    const row = el.closest('.item-row');
    const select = row.querySelector('.product-select');
    const qty = row.querySelector('.quantity').value || 0;
    const price = select.selectedOptions[0]?.dataset.price || 0;

    const subtotal = price * qty;

    row.querySelector('.price').innerText = 'Rp ' + Number(price).toLocaleString();
    row.querySelector('.subtotal').innerText = 'Rp ' + subtotal.toLocaleString();

    updateTotal();
}

function updateTotal() {
    let total = 0;
    let items = 0;

    document.querySelectorAll('.item-row').forEach(row => {
        const qty = row.querySelector('.quantity').value || 0;
        const sub = row.querySelector('.subtotal').innerText.replace(/\D/g,'');
        if(qty > 0) items += Number(qty);
        total += Number(sub);
    });

    document.getElementById('grandTotal').innerText =
        'Rp ' + total.toLocaleString();
    document.getElementById('subtotalText').innerText =
        'Rp ' + total.toLocaleString();
    document.getElementById('itemCount').innerText = items;
}

function removeRow(btn) {
    btn.closest('.item-row').remove();
    updateTotal();
}
</script>
@endsection
