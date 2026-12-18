@extends('layouts.app')

@section('content')
<div class="flex-1 flex overflow-hidden">
    <div class="flex-1 overflow-y-auto p-8 bg-slate-50">
        
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <img src="{{ asset('images/riwayat-transaksi.png') }}" alt="Order History" class="w-10 h-10 object-contain">
                <div>
                    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Riwayat Transaksi</h1>
                    <p class="text-xs font-semibold text-slate-500 tracking-widest uppercase mt-0.5">Kelola dan pantau status pesanan danusan</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 mb-6 shadow-sm flex flex-wrap justify-between items-center gap-4">
            <form method="GET" action="{{ route('riwayat.index') }}" class="flex items-center gap-3">
                <label class="text-xs font-bold text-slate-500 tracking-widest uppercase whitespace-nowrap">Status Pembayaran:</label>
                <select name="status" onchange="this.form.submit()" 
                        class="px-4 py-2 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 text-xs font-bold uppercase tracking-wider focus:outline-none focus:border-itfest focus:ring-2 focus:ring-itfest/15 transition-all cursor-pointer">
                    <option value="" {{ request('status')==='' ? 'selected' : '' }}>Semua Status</option>
                    <option value="completed" {{ request('status')==='completed' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" {{ request('status')==='pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('status')==='failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </form>
            <span class="text-xs text-slate-500 font-medium whitespace-nowrap">Menampilkan {{ $orders->count() }} data</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="text-left px-5 py-4 font-bold text-slate-500 text-[11px] tracking-widest uppercase whitespace-nowrap">Order #</th>
                            <th class="text-left px-5 py-4 font-bold text-slate-500 text-[11px] tracking-widest uppercase whitespace-nowrap">Tanggal &amp; Waktu</th>
                            <th class="text-left px-5 py-4 font-bold text-slate-500 text-[11px] tracking-widest uppercase whitespace-nowrap">Pembeli</th>
                            <th class="text-left px-5 py-4 font-bold text-slate-500 text-[11px] tracking-widest uppercase whitespace-nowrap">Metode</th>
                            <th class="text-left px-5 py-4 font-bold text-slate-500 text-[11px] tracking-widest uppercase whitespace-nowrap">Status</th>
                            <th class="text-right px-5 py-4 font-bold text-slate-500 text-[11px] tracking-widest uppercase whitespace-nowrap">Total Bayar</th>
                            <th class="text-center px-5 py-4 font-bold text-slate-500 text-[11px] tracking-widest uppercase whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($orders as $order)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-4 font-bold text-slate-800 font-mono whitespace-nowrap align-middle">{{ $order->order_number }}</td>
                                <td class="px-5 py-4 text-slate-600 font-medium whitespace-nowrap align-middle">{{ $order->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-5 py-4 text-slate-800 font-semibold whitespace-nowrap align-middle">{{ $order->customer_name ?? '-' }}</td>
                                <td class="px-5 py-4 text-slate-600 uppercase text-xs font-bold whitespace-nowrap align-middle">{{ $order->payment_method ?? '-' }}</td>
                                
                                <td class="px-5 py-4 whitespace-nowrap align-middle">
                                    @php $status = $order->status; @endphp
                                    
                                    @if($status === 'completed')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-itfest-light text-itfest border border-blue-200 tracking-wider uppercase">
                                            <img src="{{ asset('images/success.png') }}" class="w-3 h-3 object-contain" alt="Success">
                                            Completed
                                        </span>
                                    @elseif($status === 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-50 text-amber-600 border border-amber-200 tracking-wider uppercase">
                                            <img src="{{ asset('images/pending.png') }}" class="w-3 h-3 object-contain" alt="Pending">
                                            Pending
                                        </span>
                                    @elseif($status === 'failed')
                                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-rose-50 text-rose-600 border border-rose-200 tracking-wider uppercase">Failed</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-slate-100 text-slate-600 tracking-wider uppercase">{{ $status }}</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-right font-extrabold text-base text-itfest whitespace-nowrap align-middle">
                                    Rp {{ number_format((float)$order->total_amount, 0, ',', '.') }}
                                </td>
                                
                                <td class="px-5 py-4 text-center whitespace-nowrap align-middle">
                                    <div class="flex items-center justify-center">
                                        <form action="{{ route('transaksi.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin menghapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-[10px] font-extrabold uppercase tracking-wider transition-colors border border-rose-200 shadow-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center text-slate-400 text-xs font-bold tracking-widest uppercase">Belum ada transaksi recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>

    </div>
</div>

@endsection