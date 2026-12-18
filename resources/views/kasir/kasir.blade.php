@extends('layouts.app')

@section('content')
@php
    $mappedProducts = $products;
@endphp

<div class="flex-1 flex overflow-hidden" x-data="kasirApp()">

    <div class="w-9/12 flex flex-col h-full bg-slate-50 p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Menu Danusan ITFest</h1>
            </div>
            
            <div class="w-72 relative">
                <input type="text" x-model="searchQuery" placeholder="Cari menu danusan..."
                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:border-itfest focus:ring-2 focus:ring-itfest/15 transition-all shadow-sm pl-9">
                <div class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 flex items-center justify-center pointer-events-none opacity-60">
                    <img src="{{ asset('images/search.png') }}" class="w-full h-full object-contain" alt="Search">
                </div>
                <button x-show="searchQuery.length > 0" @click="searchQuery = ''" class="absolute right-3 top-2.5 text-xs font-bold text-slate-400 hover:text-slate-700">&times;</button>
            </div>
        </div>

        <div class="mb-6">
            <div class="flex flex-wrap gap-2">
                <button @click="selectedCategory = 'all'" 
                        :class="selectedCategory === 'all' ? 'bg-itfest text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200 hover:border-itfest'"
                        class="px-5 py-2.5 rounded-xl text-xs font-extrabold transition-all uppercase tracking-wider">
                    Semua Menu
                </button>
                
                @foreach($categories as $cat)
                <button @click="selectedCategory = '{{ $cat->slug }}'" 
                        :class="selectedCategory === '{{ $cat->slug }}' ? 'bg-itfest text-white shadow-md' : 'bg-white text-slate-700 border border-slate-200 hover:border-itfest'"
                        class="px-5 py-2.5 rounded-xl text-xs font-extrabold transition-all uppercase tracking-wider">
                    {{ $cat->name }}
                </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-3 xl:grid-cols-4 gap-5 pb-6">
            <template x-for="product in filteredProducts" :key="product.id">
                <div class="bg-white rounded-2xl border p-4 flex flex-col justify-between transition-all duration-200 group relative border-slate-200 hover:border-itfest hover:shadow-lg cursor-pointer"
                    @click="addToCart(product)">

                    <div>
                        <div class="w-full h-32 rounded-xl mb-3 flex items-center justify-center p-2 border bg-itfest-light border-blue-100 overflow-hidden">
                            <img x-show="product.image" :src="`{{ asset('images') }}/${product.image}`" :alt="product.name" class="w-full h-full object-contain rounded-lg">
                            <span x-show="!product.image" class="font-extrabold text-slate-900 text-center text-lg" x-text="product.name"></span>
                        </div>
                        <h3 class="font-bold text-sm md:text-base leading-snug text-slate-800" x-text="product.name"></h3> 
                        <p class="text-[11px] text-slate-500 mt-1 line-clamp-2" x-text="product.description"></p>
                    </div>

                    <div class="flex justify-between items-center mt-4 pt-3 border-t border-slate-100">
                        <span class="font-extrabold text-sm md:text-base text-slate-900" x-text="formatRupiah(product.base_price)"></span>
                    </div>
                </div>
            </template>
        </div>

        <div x-show="filteredProducts.length === 0" x-cloak class="flex flex-col items-center justify-center py-20 text-center">
            <img src="{{ asset('images/keranjang.png') }}" alt="Not Found" class="w-16 h-16 object-contain opacity-40 mb-3 grayscale">
            <h3 class="text-lg font-extrabold text-slate-800">Menu Tidak Ditemukan</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-xs">Tidak ada menu yang sesuai kata kunci <span class="font-bold text-slate-800" x-text="searchQuery ? '“' + searchQuery + '”' : ''"></span>.</p>
            <button @click="searchQuery = ''; selectedCategory = 'all'" class="mt-4 px-4 py-2 bg-itfest text-white rounded-xl text-xs font-bold uppercase tracking-wider">Reset Filter</button>
        </div>
    </div>

    <div class="w-3/12 bg-white border-l border-slate-200 h-full flex flex-col justify-between shadow-xl z-10">

        <div class="p-5 border-b border-slate-200 bg-slate-50/50">
            <div>
                <label class="block text-[10px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Nama Pembeli / Pembeli</label>
                <input type="text" x-model="customerName" placeholder="Masukkan Nama Pembeli..."
                    class="w-full px-3 py-2 border border-slate-200 rounded-xl text-xs bg-white focus:outline-none focus:border-itfest focus:ring-2 focus:ring-itfest/15 transition-all font-semibold">
            </div>
        </div>

        <div class="flex-1 overflow-y-auto p-5 space-y-3 divide-y divide-slate-100">
            <template x-if="cart.length === 0">
                <div class="h-full flex flex-col items-center justify-center text-center">
                    <img src="{{ asset('images/keranjang.png') }}" alt="Empty Cart" class="w-14 h-14 object-contain opacity-30 mb-2">
                    <p class="font-bold text-slate-500 text-xs">Keranjang Kosong</p>
                </div>
            </template>
            <template x-for="(item, index) in cart" :key="index">
                <div class="pt-3 first:pt-0 flex items-start justify-between">
                    <div class="flex-1 pr-2">
                        <h4 class="font-bold text-slate-800 text-xs leading-snug" x-text="item.name"></h4>
                        <span class="text-[11px] font-extrabold text-slate-900 block mt-0.5" x-text="formatRupiah(item.base_price * item.qty)"></span>
                    </div>
                    <div class="flex items-center space-x-1 bg-slate-100 p-1 rounded-lg border border-slate-200">
                        <button class="w-6 h-6 bg-white hover:bg-itfest hover:text-white text-slate-700 rounded-md text-xs font-bold transition-colors flex items-center justify-center shadow-sm"
                            @click="item.qty > 1 ? item.qty-- : removeFromCart(index)">-</button>
                        <span class="text-xs font-extrabold w-4 text-center text-slate-800" x-text="item.qty"></span>
                        <button class="w-6 h-6 bg-white hover:bg-itfest hover:text-white text-slate-700 rounded-md text-xs font-bold transition-colors flex items-center justify-center shadow-sm"
                            @click="item.qty++">+</button>
                    </div>
                </div>
            </template>
        </div>

        <div class="p-5 bg-slate-50 border-t border-slate-200 space-y-3">
            <div class="space-y-1.5 text-[11px] font-medium text-slate-600">
                <div class="flex justify-between"><span>Subtotal</span><span class="font-bold text-slate-800" x-text="formatRupiah(subtotal)"></span></div>
                <div class="flex justify-between border-t border-slate-200 pt-2.5 text-sm font-bold text-slate-800">
                    <span>Total Bayar</span>
                    <span class="font-extrabold text-lg text-slate-900" x-text="formatRupiah(total)"></span>
                </div>
            </div>

                <button class="w-full py-3 rounded-xl font-bold transition-all tracking-wider text-xs uppercase shadow-md block cursor-pointer"
                    :class="cart.length > 0 ? 'bg-green-600 hover:bg-green-700 text-white shadow-green-600/20' : 'bg-slate-200 text-slate-500 cursor-not-allowed shadow-none'"
                    :style="cart.length > 0 ? 'background-color: #16a34a; color: #ffffff;' : 'background-color: #e2e8f0; color: #64748b;'"
                    :disabled="cart.length === 0" @click="showPaymentModal = true">
                Proses Pembayaran
            </button>
        </div>
    </div>

    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 z-50" x-show="showPaymentModal" x-cloak>
        <div class="bg-white rounded-3xl max-w-md w-full p-7 shadow-2xl space-y-6 border border-slate-200" @click.away="showPaymentModal = false">

            <div class="flex justify-between items-center border-b border-slate-200 pb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-800">Pembayaran Pesanan</h3>
                    <p class="text-xs text-slate-500 font-semibold mt-0.5">Masukkan uang yang diterima</p>
                </div>
                <button class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 hover:text-slate-800 hover:bg-slate-200 text-lg font-bold transition-all flex items-center justify-center" @click="showPaymentModal = false">&times;</button>
            </div>

            <div class="space-y-3 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">Uang Diterima</label>
                <input type="number" x-model.number="amountPaid" min="0" step="100"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-lg font-bold text-slate-800 focus:outline-none focus:border-itfest focus:ring-2 focus:ring-itfest/15 bg-white transition-all">
                <div class="flex justify-between text-xs pt-1">
                    <span class="text-slate-500 font-medium">Kembalian:</span>
                    <span class="font-extrabold text-slate-900 text-base" x-text="formatRupiah(change)"></span>
                </div>
            </div>

            <div class="border-t border-slate-200 pt-4">
                <button class="w-full py-3.5 bg-itfest hover:bg-itfest-hover text-white font-bold rounded-xl transition-all tracking-wider text-xs uppercase shadow-md shadow-itfest/20 disabled:opacity-40 disabled:cursor-not-allowed"
                        :disabled="amountPaid < total"
                        @click="submitOrder()">
                    Konfirmasi
                </button>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('kasirApp', () => ({
            products: @json($mappedProducts),
            cart: [],
            customerName: '',
            selectedCategory: 'all',
            searchQuery: '',
            orderType: 'dine-in',
            showPaymentModal: false,
            paymentMethod: 'cash',
            amountPaid: 0,

            get filteredProducts() {
                return this.products.filter(item => {
                    const matchesCat = (this.selectedCategory === 'all') || (item.category_slug === this.selectedCategory);
                    const matchesSearch = item.name.toLowerCase().includes(this.searchQuery.toLowerCase()) || (item.description && item.description.toLowerCase().includes(this.searchQuery.toLowerCase()));
                    return matchesCat && matchesSearch;
                });
            },

            addToCart(product) {
                let existingItem = this.cart.find(item => item.id === product.id);
                if (existingItem) {
                    existingItem.qty++;
                } else {
                    this.cart.push({
                        id: product.id,
                        name: product.name,
                        base_price: product.base_price,
                        qty: 1
                    });
                }
            },

            removeFromCart(index) {
                this.cart.splice(index, 1);
            },

            get subtotal() {
                return this.cart.reduce((sum, item) => sum + (item.base_price * item.qty), 0);
            },

            get total() {
                return this.subtotal;
            },

            get change() {
                return this.amountPaid >= this.total ? this.amountPaid - this.total : 0;
            },

            formatRupiah(number) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
            },

            submitOrder() {
                if (this.cart.length === 0) return;

                fetch('/kasir/checkout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        customer_name: this.customerName,
                        order_type: 'dine-in',
                        cart: this.cart,
                        payment_method: 'cash',
                        amount_paid: this.amountPaid
                    })
                })
                .then(res => {
                    if (!res.ok) throw new Error('Server Error');
                    return res.json();
                })
                .then(data => {
                    if (data.snap_token) {
                        this.showPaymentModal = false;
                        window.snap.pay(data.snap_token, {
                            onSuccess: function(result){
                                location.reload();
                            },
                            onPending: function(result){
                                alert('Order ID: ' + data.order_id + '\n\nSilakan cek status pembayaran di Midtrans Sandbox.');
                                location.reload();
                            },
                            onError: function(result){
                                alert('Pembayaran Gagal!');
                            }
                        });
                    } else if (data.success) {
                        location.reload();
                    }
                })
                .catch(err => {
                    alert('Transaksi Gagal: ' + err.message);
                });
            }
        }));
    });
</script>
@endsection