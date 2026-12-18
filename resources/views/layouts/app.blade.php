<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ITFest POS - Danusan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <style>
        body, button, input, select, textarea { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 antialiased h-screen overflow-hidden text-slate-800 selection:bg-itfest selection:text-white">
    <div class="flex h-full">

        <div class="w-64 bg-white flex flex-col justify-between py-6 px-4 flex-shrink-0 border-r border-slate-200 shadow-sm z-20">
            <div>
                <div class="flex items-center justify-center mb-8 border-b border-slate-100 pb-5">
                    <img src="{{ asset('images/LogoITF.png') }}" alt="ITFest Logo" class="w-20 h-20 object-contain">
                </div>

                <div class="space-y-2">
                    <a href="{{ route('kasir.index') }}"
                       class="w-full py-3 px-4 text-xs font-bold tracking-wider uppercase rounded-xl transition-all duration-200 flex items-center gap-3 
                       {{ request()->routeIs('kasir.index') 
                            ? 'text-slate-800 bg-slate-50 ring-1 ring-slate-200 shadow-sm' 
                            : 'text-slate-500 bg-white hover:bg-slate-50 hover:text-slate-800' }}">
                        <div class="p-1.5 rounded-lg shrink-0 {{ request()->routeIs('kasir.index') ? 'bg-itfest/10' : 'bg-slate-100' }}">
                            <img src="{{ asset('images/kasir.png') }}" alt="Cashier" class="w-4 h-4 object-contain {{ request()->routeIs('kasir.index') ? '' : 'grayscale opacity-60' }}">
                        </div>
                        <span>Cashier</span>
                    </a>

                    <a href="{{ route('riwayat.index') }}"
                       class="w-full py-3 px-4 text-xs font-bold tracking-wider uppercase rounded-xl transition-all duration-200 flex items-center gap-3 
                       {{ request()->routeIs('riwayat.index') 
                            ? 'text-slate-800 bg-slate-50 ring-1 ring-slate-200 shadow-sm' 
                            : 'text-slate-500 bg-white hover:bg-slate-50 hover:text-slate-800' }}">
                        <div class="p-1.5 rounded-lg shrink-0 {{ request()->routeIs('riwayat.index') ? 'bg-itfest/10' : 'bg-slate-100' }}">
                            <img src="{{ asset('images/riwayat-transaksi.png') }}" alt="Order History" class="w-5 h-5 object-contain {{ request()->routeIs('riwayat.index') ? '' : 'grayscale opacity-60' }}">
                        </div>
                        <span>Order History</span>
                    </a>

                    <a href="{{ route('dashboard.index') }}"
                       class="w-full py-3 px-4 text-xs font-bold tracking-wider uppercase rounded-xl transition-all duration-200 flex items-center gap-3 
                       {{ request()->routeIs('dashboard.index') 
                            ? 'text-slate-800 bg-slate-50 ring-1 ring-slate-200 shadow-sm' 
                            : 'text-slate-500 bg-white hover:bg-slate-50 hover:text-slate-800' }}">
                        <div class="p-1.5 rounded-lg shrink-0 {{ request()->routeIs('dashboard.index') ? 'bg-itfest/10' : 'bg-slate-100' }}">
                            <img src="{{ asset('images/dashboard.png') }}" alt="Dashboard" class="w-5 h-5 object-contain {{ request()->routeIs('dashboard.index') ? '' : 'grayscale opacity-60' }}">
                        </div>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-4 px-2">
                <div class="flex items-center justify-between mb-3">
                    <div class="text-xs font-bold text-slate-800">Panitia Danusan</div>
                    <div class="w-2.5 h-2.5 shrink-0 rounded-full bg-green-600" style="background-color: #16a34a;"></div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2.5 px-4 text-center text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-xl text-[11px] font-bold uppercase tracking-widest transition-all">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>

        <div class="flex-1 flex overflow-hidden">
            @yield('content')
        </div>

    </div>
</body>
</html>