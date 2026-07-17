<x-app-layout>
    <x-slot name="title">{{ $event->judul }} – BengTix</x-slot>

    @php
        $isUpcoming = $event->tanggal_waktu->isFuture();
        $isOngoing  = $event->tanggal_waktu->between(now()->subHours(3), now());
        $isPast     = !$isUpcoming && !$isOngoing;
    @endphp

    {{-- ===== HERO BANNER ===== --}}
    <div class="relative w-full h-80 md:h-96 overflow-hidden">
        <img src="{{ $event->image_url }}"
             alt="{{ $event->judul }}"
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-full p-6 md:p-10">
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-1.5 text-white/80 hover:text-white text-sm mb-3 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                </svg>
                Kembali
            </a>
            <div class="flex items-center gap-2 mb-2">
                @if($isUpcoming)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-500/80 text-white backdrop-blur-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse inline-block"></span> Upcoming
                    </span>
                @elseif($isOngoing)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/80 text-white backdrop-blur-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse inline-block"></span> Sedang Berlangsung
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-500/80 text-white backdrop-blur-sm">
                        Selesai
                    </span>
                @endif
                <span class="text-white/70 text-xs">{{ $event->kategori->nama ?? '-' }}</span>
            </div>
            <h1 class="text-2xl md:text-4xl font-bold text-white leading-tight">{{ $event->judul }}</h1>
        </div>
    </div>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="max-w-7xl mx-auto px-4 md:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- LEFT: Info & Deskripsi --}}
            <div class="lg:col-span-2 flex flex-col gap-6">

                {{-- Info Row --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    {{-- Tanggal --}}
                    <div class="flex items-start gap-3 bg-base-100 rounded-xl border border-base-200 shadow-sm p-4">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
                                <line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-medium">Tanggal</p>
                            <p class="text-sm font-semibold text-gray-800">{{ $event->tanggal_waktu->translatedFormat('d F Y') }}</p>
                            <p class="text-xs text-gray-500">{{ $event->tanggal_waktu->format('H:i') }} WIB</p>
                        </div>
                    </div>
                    {{-- Lokasi --}}
                    <div class="flex items-start gap-3 bg-base-100 rounded-xl border border-base-200 shadow-sm p-4">
                        <div class="w-9 h-9 rounded-lg bg-rose-50 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-rose-600" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-medium">Lokasi</p>
                            <p class="text-sm font-semibold text-gray-800">{{ $event->lokasi ?? 'Belum ditentukan' }}</p>
                        </div>
                    </div>
                    {{-- Kategori --}}
                    <div class="flex items-start gap-3 bg-base-100 rounded-xl border border-base-200 shadow-sm p-4">
                        <div class="w-9 h-9 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-600" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                <line x1="7" y1="7" x2="7.01" y2="7"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 font-medium">Kategori</p>
                            <p class="text-sm font-semibold text-gray-800">{{ $event->kategori->nama ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="bg-base-100 rounded-xl border border-base-200 shadow-sm p-6">
                    <h2 class="text-base font-bold text-gray-800 mb-3">Tentang Event</h2>
                    <div class="prose prose-sm max-w-none text-gray-600 leading-relaxed">
                        {!! nl2br(e($event->deskripsi)) !!}
                    </div>
                </div>

                {{-- Related Events --}}
                @if($relatedEvents->isNotEmpty())
                    <div>
                        <h2 class="text-base font-bold text-gray-800 mb-4">Event Serupa</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($relatedEvents as $related)
                                <a href="{{ route('events.show', $related) }}"
                                   class="flex gap-3 bg-base-100 rounded-xl border border-base-200 shadow-sm p-3 hover:shadow-md transition-shadow">
                                    <img src="{{ $related->image_url }}"
                                         alt="{{ $related->judul }}"
                                         class="w-20 h-20 rounded-lg object-cover shrink-0">
                                    <div class="flex flex-col justify-center">
                                        <p class="text-sm font-semibold text-gray-800 line-clamp-2">{{ $related->judul }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $related->tanggal_waktu->translatedFormat('d F Y') }}</p>
                                        @if($related->tikets->isNotEmpty())
                                            <p class="text-xs font-bold text-blue-700 mt-1">
                                                Rp {{ number_format($related->tikets->min('harga'), 0, ',', '.') }}
                                            </p>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

            {{-- RIGHT: Tiket & Beli --}}
            <div class="lg:col-span-1">
                <div class="sticky top-4">
                    <div class="bg-base-100 rounded-2xl border border-base-200 shadow-md overflow-hidden">
                        <div class="px-6 py-4 border-b border-base-200 bg-blue-900">
                            <h2 class="font-bold text-white text-base">Pilih Tiket</h2>
                            <p class="text-blue-200 text-xs mt-0.5">Amankan tiketmu sekarang!</p>
                        </div>

                        @if($isPast)
                            <div class="flex flex-col items-center justify-center py-10 text-gray-400 px-6 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mb-2 opacity-40" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/>
                                </svg>
                                <p class="text-sm font-medium">Event ini sudah selesai.</p>
                                <p class="text-xs mt-1">Penjualan tiket telah ditutup.</p>
                            </div>
                        @elseif($event->tikets->isEmpty())
                            <div class="flex flex-col items-center justify-center py-10 text-gray-400 px-6 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mb-2 opacity-40" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v2z"/>
                                </svg>
                                <p class="text-sm">Tiket belum tersedia.</p>
                            </div>
                        @else
                            @auth
                                <form id="order-form" method="POST" action="{{ route('orders.store') }}">
                                    @csrf
                                    <input type="hidden" name="event_id" value="{{ $event->id }}">

                                    <div class="divide-y divide-base-200">
                                        @foreach($event->tikets as $tiket)
                                            @php $soldOut = $tiket->stok <= 0; @endphp
                                            <div class="p-4 {{ $soldOut ? 'opacity-50' : '' }}">
                                                <div class="flex items-start justify-between gap-3 mb-2">
                                                    <div>
                                                        <p class="font-semibold text-gray-800 text-sm">{{ $tiket->tipe }}</p>
                                                        <p class="text-xs text-gray-500 mt-0.5">
                                                            Stok: <span class="{{ $tiket->stok <= 5 && !$soldOut ? 'text-orange-600 font-semibold' : '' }}">
                                                                {{ $soldOut ? 'Habis' : number_format($tiket->stok, 0, ',', '.') . ' tersisa' }}
                                                            </span>
                                                        </p>
                                                    </div>
                                                    <div class="text-right shrink-0">
                                                        <p class="font-bold text-blue-700 text-sm">
                                                            Rp {{ number_format($tiket->harga, 0, ',', '.') }}
                                                        </p>
                                                        <p class="text-xs text-gray-400">/tiket</p>
                                                    </div>
                                                </div>
                                                {{-- Quantity control --}}
                                                @if(!$soldOut)
                                                    <div class="flex items-center gap-2 mt-2">
                                                        <button type="button"
                                                                class="qty-btn w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition text-base font-bold"
                                                                data-action="minus" data-id="{{ $tiket->id }}">−</button>
                                                        <input type="number"
                                                               id="qty-{{ $tiket->id }}"
                                                               name="tikets[{{ $tiket->id }}]"
                                                               value="0"
                                                               min="0"
                                                               max="{{ $tiket->stok }}"
                                                               data-price="{{ $tiket->harga }}"
                                                               data-id="{{ $tiket->id }}"
                                                               class="qty-input w-12 text-center border border-gray-300 rounded-lg text-sm font-semibold focus:outline-none focus:border-blue-500"
                                                               readonly>
                                                        <button type="button"
                                                                class="qty-btn w-7 h-7 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition text-base font-bold"
                                                                data-action="plus" data-id="{{ $tiket->id }}" data-max="{{ $tiket->stok }}">+</button>
                                                        <span class="text-xs text-gray-400 ml-1" id="subtotal-{{ $tiket->id }}"></span>
                                                    </div>
                                                @else
                                                    <span class="inline-block mt-2 px-2.5 py-1 rounded-full text-xs bg-gray-100 text-gray-500 font-medium">Stok Habis</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>

                                    {{-- Total & Submit --}}
                                    <div class="px-5 py-4 bg-gray-50 border-t border-base-200">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="text-sm text-gray-600">Total Pembayaran</span>
                                            <span id="grand-total" class="text-lg font-bold text-blue-800">Rp 0</span>
                                        </div>
                                        <button type="submit"
                                                id="submit-order"
                                                disabled
                                                class="btn w-full bg-blue-900 hover:bg-blue-800 text-white font-semibold transition disabled:opacity-50 disabled:cursor-not-allowed">
                                            Beli Sekarang
                                        </button>
                                    </div>
                                </form>
                            @else
                                <div class="p-6 text-center">
                                    <p class="text-sm text-gray-600 mb-4">Kamu harus login dulu untuk beli tiket.</p>
                                    <a href="{{ route('login') }}" class="btn bg-blue-900 hover:bg-blue-800 text-white w-full">
                                        Login untuk Beli Tiket
                                    </a>
                                    <a href="{{ route('register') }}" class="btn btn-outline w-full mt-2">Daftar Sekarang</a>
                                </div>
                            @endauth
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            const inputs   = document.querySelectorAll('.qty-input');
            const totalEl  = document.getElementById('grand-total');
            const submitBtn = document.getElementById('submit-order');

            function formatRp(n) {
                return 'Rp ' + n.toLocaleString('id-ID');
            }

            function recalc() {
                let grand = 0;
                inputs.forEach(input => {
                    const qty   = parseInt(input.value) || 0;
                    const price = parseInt(input.dataset.price) || 0;
                    const sub   = qty * price;
                    grand += sub;
                    const subEl = document.getElementById('subtotal-' + input.dataset.id);
                    if (subEl) subEl.textContent = sub > 0 ? formatRp(sub) : '';
                });
                if (totalEl) totalEl.textContent = formatRp(grand);
                if (submitBtn) submitBtn.disabled = grand === 0;
            }

            document.querySelectorAll('.qty-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    const id     = this.dataset.id;
                    const input  = document.getElementById('qty-' + id);
                    const max    = parseInt(this.dataset.max) || 999;
                    let val      = parseInt(input.value) || 0;

                    if (this.dataset.action === 'plus')  val = Math.min(val + 1, max);
                    if (this.dataset.action === 'minus') val = Math.max(val - 1, 0);

                    input.value = val;
                    recalc();
                });
            });

            inputs.forEach(i => i.addEventListener('change', recalc));
        })();
    </script>
    @endpush

</x-app-layout>
