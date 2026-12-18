@extends('layouts.app')

@section('content')
<div class="flex-1 flex overflow-hidden">
    <div class="flex-1 overflow-y-auto p-8 bg-slate-50">
        
        <div class="flex items-center gap-4 mb-8">
            <img src="{{ asset('images/dashboard.png') }}" alt="Dashboard Icon" class="w-12 h-12 object-contain">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">ITFest Danusan Analytics</h1>
                <p class="text-xs font-semibold text-slate-500 tracking-widest uppercase mt-0.5">Real-time overview of ITFest canteen sales &amp; performance</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mb-6">
            
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-itfest transition-all flex flex-col justify-between">
                <div class="text-[11px] font-bold text-slate-500 tracking-widest uppercase">Today's Revenue</div>
                <div class="text-2xl font-extrabold text-slate-800 mt-3">
                    Rp {{ number_format((float)$todayTotal, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-itfest transition-all flex flex-col justify-between">
                <div class="text-[11px] font-bold text-slate-500 tracking-widest uppercase">Weekly Revenue</div>
                <div class="text-2xl font-extrabold text-itfest mt-3">
                    Rp {{ number_format((float)$weeklyTotal, 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:border-itfest transition-all flex flex-col justify-between">
                <div class="text-[11px] font-bold text-slate-500 tracking-widest uppercase">Today's Customers</div>
                <div class="text-2xl font-extrabold text-slate-800 mt-3">
                    {{ $todayCustomers }} <span class="text-xs font-semibold text-slate-500">Orders</span>
                </div>
            </div>

        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-extrabold text-slate-800 text-base">Weekly Revenue Trend</h2>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Last 7 days income distribution</p>
                    </div>
                    <span class="text-[10px] font-extrabold bg-itfest-light text-itfest px-3 py-1 rounded-full border border-blue-200 tracking-wider uppercase">Bar Chart</span>
                </div>
                <div class="h-64 w-full">
                    <canvas id="weeklyColumnChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-extrabold text-slate-800 text-base">Monthly Revenue Trend</h2>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">30 days growth trajectory</p>
                    </div>
                    <span class="text-[10px] font-extrabold bg-itfest-light text-itfest px-3 py-1 rounded-full border border-blue-200 tracking-wider uppercase">Line Chart</span>
                </div>
                <div class="h-64 w-full">
                    <canvas id="monthlyLineChart"></canvas>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm lg:col-span-3 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h2 class="font-extrabold text-slate-800 text-base">Transaction Description</h2>
                            <p class="text-xs text-slate-500 font-medium mt-0.5">Live monitoring of latest 7 transactions</p>
                        </div>
                        <span class="text-[10px] font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200 uppercase">Live Feed</span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200">
                                <tr>
                                    <th class="py-2.5 px-3">Order #</th>
                                    <th class="py-2.5 px-3">Customer</th>
                                    <th class="py-2.5 px-3">Method</th>
                                    <th class="py-2.5 px-3">Status</th>
                                    <th class="py-2.5 px-3 text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @forelse($recentOrders as $order)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-2.5 px-3 font-mono font-bold text-slate-800">{{ $order->order_number }}</td>
                                    <td class="py-2.5 px-3 text-slate-800 font-semibold">{{ $order->customer_name ?? '-' }}</td>
                                    <td class="py-2.5 px-3">
                                        @if(strtolower($order->payment_method) == 'cash')
                                            <span class="inline-flex items-center gap-1 font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded text-[10px] uppercase">
                                                <img src="{{ asset('images/uang.png') }}" class="w-3 h-3 object-contain" alt="Cash"> Cash
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 font-bold text-itfest bg-itfest-light px-2 py-0.5 rounded text-[10px] uppercase">
                                                <img src="{{ asset('images/e-wallet.png') }}" class="w-3 h-3 object-contain" alt="E-Wallet"> E-Wallet
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3">
                                        @if($order->status === 'completed')
                                            <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-itfest bg-itfest-light px-2 py-0.5 rounded-full border border-blue-200 uppercase">
                                                <img src="{{ asset('images/success.png') }}" class="w-2.5 h-2.5 object-contain" alt="Success"> Completed
                                            </span>
                                        @elseif($order->status === 'pending')
                                            <span class="inline-flex items-center gap-1 text-[10px] font-extrabold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200 uppercase">
                                                <img src="{{ asset('images/pending.png') }}" class="w-2.5 h-2.5 object-contain" alt="Pending"> Pending
                                            </span>
                                        @else
                                            <span class="text-[10px] font-bold text-slate-500 uppercase">{{ $order->status }}</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-extrabold text-itfest">Rp {{ number_format((float)$order->total_amount, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400 text-xs">No recent transactions recorded yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-right">
                    <a href="{{ route('riwayat.index') }}" class="text-[11px] font-extrabold text-itfest hover:underline uppercase tracking-wider">View All Transaction History &rarr;</a>
                </div>
            </div>

            <div class="lg:col-span-1 flex flex-col gap-6">
                <div onclick="openModal('modalItems')" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex-1 flex flex-col justify-between cursor-pointer hover:border-itfest transition-all group">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h2 class="font-extrabold text-slate-800 text-sm group-hover:text-itfest transition-colors">Most Bought Items</h2>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5">Top 4 specific menu</p>
                            </div>
                            <span class="text-[10px] font-extrabold text-itfest bg-itfest-light px-2 py-1 rounded-md border border-blue-200 group-hover:bg-itfest group-hover:text-white transition-all">View All ↗</span>
                        </div>

                        <div class="space-y-2.5">
                            @forelse($topItems as $item)
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-800 leading-tight truncate pr-2">{{ $item['name'] }}</span>
                                <span class="text-[11px] font-extrabold bg-slate-100 text-itfest px-2 py-0.5 rounded-md border border-slate-200 shrink-0">{{ $item['sold'] }} pcs</span>
                            </div>
                            @empty
                            <p class="text-xs text-slate-400 text-center py-2">No item data yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div onclick="openModal('modalCategories')" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex-1 flex flex-col justify-between cursor-pointer hover:border-itfest transition-all group">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div>
                                <h2 class="font-extrabold text-slate-800 text-sm group-hover:text-itfest transition-colors">Top Categories</h2>
                                <p class="text-[11px] text-slate-500 font-medium mt-0.5">Top 4 sales distribution</p>
                            </div>
                            <span class="text-[10px] font-extrabold text-itfest bg-itfest-light px-2 py-1 rounded-md border border-blue-200 group-hover:bg-itfest group-hover:text-white transition-all">View All ↗</span>
                        </div>

                        <div class="space-y-3">
                            @forelse($topCategories as $cat)
                            <div>
                                <div class="flex justify-between text-[11px] font-bold mb-1">
                                    <span class="text-slate-800">{{ $cat['name'] }}</span>
                                    <span class="text-itfest font-extrabold">{{ $cat['percentage'] }}%</span>
                                </div>
                                <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden border border-slate-200">
                                    <div class="h-full rounded-full transition-all duration-500" style="width: {{ $cat['percentage'] }}%; background-color: #053FBE;"></div>
                                </div>
                            </div>
                            @empty
                            <p class="text-xs text-slate-400 text-center py-2">No category data yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    const weeklyLabels = @json($dailyLabels);
    const weeklyAmounts = @json($dailyAmounts);
    const ctxWeekly = document.getElementById('weeklyColumnChart');
    if (ctxWeekly) {
        new Chart(ctxWeekly, {
            type: 'bar',
            data: {
                labels: weeklyLabels,
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: weeklyAmounts,
                    backgroundColor: '#053FBE',
                    hoverBackgroundColor: '#032B85',
                    borderRadius: 6,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#053FBE',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: (c) => 'Rp ' + new Intl.NumberFormat('id-ID').format(c.parsed.y || 0)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 10 },
                            color: '#64748B',
                            callback: (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v)
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 10 }, color: '#64748B' }
                    }
                }
            }
        });
    }

    const monthlyLabels = @json($monthlyLabels);
    const monthlyAmounts = @json($monthlyAmounts);
    const ctxMonthly = document.getElementById('monthlyLineChart');
    if (ctxMonthly) {
        new Chart(ctxMonthly, {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Revenue (Rp)',
                    data: monthlyAmounts,
                    borderColor: '#1D63FF',
                    backgroundColor: 'rgba(29, 99, 255, 0.08)',
                    borderWidth: 2.5,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 2,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#1D63FF',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#053FBE',
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: (c) => 'Rp ' + new Intl.NumberFormat('id-ID').format(c.parsed.y || 0)
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 10 },
                            color: '#64748B',
                            callback: (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v)
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Plus Jakarta Sans', size: 9 }, color: '#64748B', maxTicksLimit: 10 }
                    }
                }
            }
        });
    }
</script>
@endsection