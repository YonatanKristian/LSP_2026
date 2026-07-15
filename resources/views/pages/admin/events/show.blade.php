@extends('layouts.admin_layouts')

@section('title', 'Detail Event – ' . $event->judul)

@section('content')

    {{-- ===================================================== --}}
    {{-- Page Header                                           --}}
    {{-- ===================================================== --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.events.index') }}"
           class="btn btn-ghost btn-sm gap-1.5 text-gray-600 hover:text-gray-900">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"/>
                <polyline points="12 19 5 12 12 5"/>
            </svg>
            Kembali
        </a>
        <div class="h-5 w-px bg-gray-300"></div>
        <div class="flex-1">
            <h2 class="text-xl font-bold text-gray-900">Detail Event</h2>
            <p class="text-xs text-gray-500 mt-0.5">Informasi lengkap event yang dipilih.</p>
        </div>
        {{-- Action Buttons --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.events.edit', $event) }}"
               class="btn btn-warning btn-sm gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                Edit
            </a>

            @if(!$hasSales)
                <form method="POST" action="{{ route('admin.events.destroy', $event) }}"
                      id="delete-form-show" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            class="btn btn-error btn-sm gap-1.5"
                            onclick="confirmDeleteShow('{{ addslashes($event->judul) }}')">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                        </svg>
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Warning: Has Sales --}}
    @if($hasSales)
        <div role="alert" class="alert alert-warning mb-5 flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                <line x1="12" y1="9" x2="12" y2="13"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <span>Event ini sudah memiliki penjualan tiket. Beberapa data tidak dapat diubah atau dihapus.</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ===================================================== --}}
        {{-- LEFT: Event Image & Quick Info                        --}}
        {{-- ===================================================== --}}
        <div class="lg:col-span-1 flex flex-col gap-5">

            {{-- Gambar --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <img src="{{ $event->image_url }}"
                     alt="{{ $event->judul }}"
                     class="w-full h-56 object-cover">
                <div class="p-4">
                    {{-- Status Badge --}}
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500 font-medium uppercase tracking-wider">Status</span>
                        @if($event->status === 'Upcoming')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs
                                         font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse inline-block"></span>
                                Upcoming
                            </span>
                        @elseif($event->status === 'Ongoing')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs
                                         font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse inline-block"></span>
                                Ongoing
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs
                                         font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400 inline-block"></span>
                                Completed
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Info Singkat --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col gap-4">
                <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Info Event</h3>

                {{-- Kategori --}}
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                            <line x1="7" y1="7" x2="7.01" y2="7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Kategori</p>
                        <p class="text-sm font-medium text-gray-800">{{ $event->kategori->nama ?? '-' }}</p>
                    </div>
                </div>

                {{-- Tanggal & Waktu --}}
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Tanggal & Waktu</p>
                        <p class="text-sm font-medium text-gray-800">
                            {{ $event->tanggal_waktu->format('d M Y') }}
                        </p>
                        <p class="text-xs text-gray-500">{{ $event->tanggal_waktu->format('H:i') }} WIB</p>
                    </div>
                </div>

                {{-- Lokasi --}}
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-600" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Lokasi</p>
                        <p class="text-sm font-medium text-gray-800">{{ $event->lokasi }}</p>
                    </div>
                </div>

                {{-- Dibuat --}}
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-gray-50 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-500" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400">Dibuat</p>
                        <p class="text-sm font-medium text-gray-800">
                            {{ $event->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- RIGHT: Detail & Tikets                                --}}
        {{-- ===================================================== --}}
        <div class="lg:col-span-2 flex flex-col gap-5">

            {{-- Judul & Deskripsi --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-3">{{ $event->judul }}</h1>
                <div class="prose prose-sm max-w-none text-gray-600 leading-relaxed">
                    {!! nl2br(e($event->deskripsi)) !!}
                </div>
            </div>

            {{-- Daftar Tiket --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Daftar Tiket</h3>
                    <span class="text-xs text-gray-400">{{ $event->tikets->count() }} tipe tiket</span>
                </div>

                @if($event->tikets->isEmpty())
                    <div class="flex flex-col items-center justify-center py-12 text-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-2 opacity-30" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v2z"/>
                        </svg>
                        <p class="text-sm">Belum ada tiket untuk event ini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="table table-zebra w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-5 py-3">Tipe Tiket</th>
                                    <th class="px-5 py-3">Harga</th>
                                    <th class="px-5 py-3 text-center">Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($event->tikets as $tiket)
                                    <tr>
                                        <td class="px-5 py-3 font-medium text-gray-800">
                                            {{ $tiket->tipe }}
                                        </td>
                                        <td class="px-5 py-3 text-gray-700">
                                            Rp {{ number_format($tiket->harga, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-3 text-center text-gray-600">
                                            {{ number_format($tiket->stok, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- Delete Confirmation Modal                             --}}
    {{-- ===================================================== --}}
    <dialog id="delete_confirm_show_modal" class="modal">
        <div class="modal-box max-w-sm">
            <div class="flex flex-col items-center text-center gap-3 py-2">
                <div class="w-14 h-14 rounded-full bg-red-50 border border-red-100 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-red-500" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                        <path d="M10 11v6M14 11v6"/>
                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">Hapus Event?</h3>
                <p class="text-sm text-gray-500">
                    Anda akan menghapus event
                    <span id="delete_show_event_name" class="font-semibold text-gray-800"></span>.
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-action justify-center gap-3 mt-2">
                <button type="button" class="btn btn-outline" onclick="delete_confirm_show_modal.close()">
                    Batal
                </button>
                <button type="button" id="confirm_delete_show_btn" class="btn btn-error gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    </svg>
                    Ya, Hapus
                </button>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

@endsection

@push('scripts')
<script>
    function confirmDeleteShow(name) {
        document.getElementById('delete_show_event_name').textContent = name;
        document.getElementById('delete_confirm_show_modal').showModal();
    }

    document.getElementById('confirm_delete_show_btn').addEventListener('click', function () {
        document.getElementById('delete-form-show').submit();
    });
</script>
@endpush
