@extends('layouts.admin_layouts')

@section('title', 'Detail Lokasi – ' . $lokasi->nama_lokasi)

@section('content')

    {{-- ===================================================== --}}
    {{-- Page Header                                           --}}
    {{-- ===================================================== --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.lokasis.index') }}"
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
            <h2 class="text-xl font-bold text-gray-900">Detail Lokasi</h2>
            <p class="text-xs text-gray-500 mt-0.5">Informasi lengkap lokasi / venue yang dipilih.</p>
        </div>
        {{-- Action Buttons --}}
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.lokasis.edit', $lokasi) }}"
               class="btn btn-warning btn-sm gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                Edit
            </a>

            @if(!$isUsed)
                <form method="POST" action="{{ route('admin.lokasis.destroy', $lokasi) }}"
                      id="delete-form-show" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="button"
                            class="btn btn-error btn-sm gap-1.5"
                            onclick="confirmDeleteShow('{{ addslashes($lokasi->nama_lokasi) }}')">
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ===================================================== --}}
        {{-- LEFT: Quick Info                                      --}}
        {{-- ===================================================== --}}
        <div class="lg:col-span-1 flex flex-col gap-5">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 text-lg mb-4">{{ $lokasi->nama_lokasi }}</h3>
                <div class="space-y-4">
                    {{-- Kota --}}
                    <div>
                        <span class="text-xs text-gray-400 font-medium uppercase tracking-wider block">Kota / Kabupaten</span>
                        <span class="text-sm font-semibold text-gray-800">{{ $lokasi->kota }}</span>
                    </div>
                    {{-- Provinsi --}}
                    <div>
                        <span class="text-xs text-gray-400 font-medium uppercase tracking-wider block">Provinsi</span>
                        <span class="text-sm font-semibold text-gray-800">{{ $lokasi->provinsi }}</span>
                    </div>
                    {{-- Kapasitas --}}
                    <div>
                        <span class="text-xs text-gray-400 font-medium uppercase tracking-wider block">Kapasitas Maksimal</span>
                        <span class="text-sm font-semibold text-gray-800">
                            {{ $lokasi->kapasitas ? number_format($lokasi->kapasitas) . ' orang' : '-' }}
                        </span>
                    </div>
                    {{-- Alamat --}}
                    <div>
                        <span class="text-xs text-gray-400 font-medium uppercase tracking-wider block">Alamat Lengkap</span>
                        <span class="text-sm text-gray-600 block mt-1 bg-gray-50 p-2.5 rounded-lg border border-gray-100 whitespace-pre-line">{{ $lokasi->alamat }}</span>
                    </div>
                </div>
            </div>

            @if($lokasi->deskripsi)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                    <h4 class="text-xs text-gray-400 font-medium uppercase tracking-wider mb-2">Deskripsi / Catatan Tambahan</h4>
                    <p class="text-sm text-gray-600 whitespace-pre-line leading-relaxed">
                        {{ $lokasi->deskripsi }}
                    </p>
                </div>
            @endif
        </div>

        {{-- ===================================================== --}}
        {{-- RIGHT: Events list using this location               --}}
        {{-- ===================================================== --}}
        <div class="lg:col-span-2 flex flex-col gap-5">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Daftar Event di Lokasi Ini</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="table table-zebra w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3">Nama Event</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Tanggal &amp; Waktu</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lokasi->events as $event)
                                <tr class="hover:bg-blue-50/40 transition-colors duration-150">
                                    {{-- Nama --}}
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-gray-900 truncate max-w-xs" title="{{ $event->judul }}">
                                            {{ $event->judul }}
                                        </div>
                                    </td>
                                    {{-- Kategori --}}
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            {{ $event->kategori->nama ?? '-' }}
                                        </span>
                                    </td>
                                    {{-- Tanggal --}}
                                    <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                                        {{ $event->tanggal_waktu->format('d M Y, H:i') }}
                                    </td>
                                    {{-- Status --}}
                                    <td class="px-4 py-3 text-center">
                                        @if($event->status === 'Upcoming')
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                Upcoming
                                            </span>
                                        @elseif($event->status === 'Ongoing')
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Ongoing
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                                                Completed
                                            </span>
                                        @endif
                                    </td>
                                    {{-- Aksi --}}
                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route('admin.events.show', $event) }}" class="btn btn-xs btn-info">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-gray-400">
                                        Belum ada event yang dijadwalkan di lokasi ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- Delete Confirmation Modal                             --}}
    {{-- ===================================================== --}}
    @if(!$isUsed)
        <dialog id="delete_confirm_modal_show" class="modal">
            <div class="modal-box max-w-sm">
                <div class="flex flex-col items-center text-center gap-3 py-2">
                    <div class="w-14 h-14 rounded-full bg-red-50 border border-red-100 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-red-500" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900">Hapus Lokasi?</h3>
                    <p class="text-sm text-gray-500">
                        Anda akan menghapus lokasi <strong id="delete_lokasi_name_show"></strong>.
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="modal-action justify-center gap-3 mt-2">
                    <button type="button" class="btn btn-outline" onclick="delete_confirm_modal_show.close()">
                        Batal
                    </button>
                    <button type="button" id="confirm_delete_btn_show" class="btn btn-error gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                             stroke-linejoin="round">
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
    @endif

@endsection

@push('scripts')
<script>
    function confirmDeleteShow(name) {
        const modal = document.getElementById('delete_confirm_modal_show');
        if (modal) {
            document.getElementById('delete_lokasi_name_show').textContent = name;
            modal.showModal();
        }
    }

    const confirmBtn = document.getElementById('confirm_delete_btn_show');
    if (confirmBtn) {
        confirmBtn.addEventListener('click', function () {
            document.getElementById('delete-form-show').submit();
        });
    }
</script>
@endpush
