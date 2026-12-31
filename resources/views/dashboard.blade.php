<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-bold text-lg text-slate-900">
                Ringkasan Kos
                <span class="text-slate-400 font-medium text-sm ml-1">
                    ({{ \Carbon\Carbon::createFromFormat('Y-m', $monthYear)->translatedFormat('F Y') }})
                </span>
            </h2>

            <!-- Profil Admin + Tombol Ikon Logout -->
            <div class="flex items-center gap-3">
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 group">
                    <div class="w-9 h-9 rounded-full bg-indigo-900 text-indigo-100 flex items-center justify-center font-bold text-sm shrink-0 group-hover:bg-indigo-800 transition">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="leading-tight">
                        <div class="text-sm font-bold text-slate-900 group-hover:text-indigo-600 transition">
                            {{ Auth::user()->name }}
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ Auth::user()->role === 'admin' ? 'Owner' : ucfirst(Auth::user()->role ?? 'Member') }}
                        </div>
                    </div>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="pl-2 border-l border-slate-200">
                    @csrf
                    <button type="submit" title="Logout"
                        class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Banner + Aksi Cepat -->
            <div class="bg-gradient-to-r from-indigo-600 via-indigo-700 to-violet-700 rounded-2xl p-6 text-white shadow-lg shadow-indigo-200/50 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-extrabold">Halo, {{ Auth::user()->name }}!</h3>
                    <p class="text-indigo-100 text-sm mt-1">Pantau ketersediaan kamar, tagihan bulanan, dan profit bersih kos dalam satu layar.</p>
                </div>
                <div class="flex flex-wrap gap-2.5 shrink-0">
                    <a href="{{ route('admin.settings.edit') }}" class="bg-white/15 hover:bg-white/25 backdrop-blur px-4 py-2 rounded-xl text-xs font-semibold transition">
                        Pengaturan Kos
                    </a>
                    <a href="{{ route('rooms.create') }}" class="bg-white/15 hover:bg-white/25 backdrop-blur px-4 py-2 rounded-xl text-xs font-semibold transition">
                        + Tambah Kamar
                    </a>
                    <a href="{{ route('tenants.create') }}" class="bg-white text-indigo-700 hover:bg-indigo-50 px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                        + Tambah Penghuni
                    </a>
                </div>
            </div>

            <!-- 4 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Total Kamar -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Total Kamar</p>
                            <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalRooms }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75"/></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                        <span class="font-semibold text-slate-700">{{ $occupiedRooms }} terisi</span> &bull;
                        <span class="font-semibold text-emerald-600">{{ $emptyRooms }} kosong</span>
                    </p>
                </div>

                <!-- Pemasukan Lunas -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Pemasukan Lunas</p>
                            <p class="text-2xl font-extrabold text-emerald-600 mt-2">Rp {{ number_format($incomeThisMonth, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">Periode {{ $monthYear }}</p>
                </div>

                <!-- Belum Dibayar -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Belum Dibayar</p>
                            <p class="text-2xl font-extrabold text-rose-600 mt-2">Rp {{ number_format($unpaidThisMonth, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">Menunggu pembayaran</p>
                </div>

                <!-- Profit Bersih -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Profit Bersih</p>
                            <p class="text-2xl font-extrabold text-indigo-600 mt-2">Rp {{ number_format($netProfit, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941"/></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-3 pt-3 border-t border-slate-100">
                        Pengeluaran: <span class="font-semibold text-rose-500">Rp {{ number_format($expenseThisMonth, 0, ',', '.') }}</span>
                    </p>
                </div>
            </div>

            <!-- Tabel Tagihan Belum Dibayar -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                    <div>
                        <h3 class="font-bold text-slate-900">Tagihan Belum Dibayar Bulan Ini</h3>
                        <p class="text-xs text-slate-500">Segera ingatkan penghuni lewat WhatsApp jika jatuh tempo.</p>
                    </div>
                    <a href="{{ route('payments.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 bg-indigo-50 px-3 py-1.5 rounded-lg transition">
                        Kelola Tagihan &rarr;
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 text-xs font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                                <th class="px-6 py-3.5">Kamar</th>
                                <th class="px-6 py-3.5">Penghuni</th>
                                <th class="px-6 py-3.5">Nominal</th>
                                <th class="px-6 py-3.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($unpaidPayments as $payment)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-6 py-4 font-bold text-slate-900">{{ $payment->tenant->room->room_number }}</td>
                                    <td class="px-6 py-4 text-slate-700">{{ $payment->tenant->name }}</td>
                                    <td class="px-6 py-4 font-semibold text-slate-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold rounded-full bg-rose-50 text-rose-600 border border-rose-200/60">
                                            Belum Bayar
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center">
                                        <div class="w-12 h-12 rounded-full bg-emerald-50 text-emerald-500 flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-700">Semua tagihan bulan ini sudah beres!</p>
                                        <p class="text-xs text-slate-400 mt-1">Tidak ada tunggakan yang perlu ditagih saat ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>