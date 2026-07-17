@extends('layouts.admin_layouts')

@section('title', 'Manajemen Lokasi')

@section('content')

    {{-- ===================================================== --}}
    {{-- Page Header                                           --}}
    {{-- ===================================================== --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Manajemen Lokasi</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola seluruh data lokasi venue event.</p>
        </div>
        <a href="{{ route('admin.lokasis.create') }}"
           class="btn btn-primary gap-2 self-start sm:self-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
            Tambah Lokasi
        </a>
    </div>

    {{-- Alert: Success --}}
    @if(session('success'))
        <div role="alert" class="alert alert-success mb-4 flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Alert: Error --}}
    @if(session('error'))
        <div role="alert" class="alert alert-error mb-4 flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div role="alert" class="alert alert-error mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ===================================================== --}}
    {{-- Filter Form                                           --}}
    {{-- ===================================================== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 mb-6">
        <form method="GET" action="{{ route('admin.lokasis.index') }}" id="filter-form">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- Search --}}
                <div class="form-control">
                    <label class="label pb-1" for="search">
                        <span class="label-text font-medium text-gray-700">Cari</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                        </span>
                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            placeholder="Nama, kota, atau alamat..."
                            class="input input-bordered w-full pl-9 text-sm"
                            autocomplete="off">
                    </div>
                </div>

                {{-- Filter Kota --}}
                <div class="form-control">
                    <label class="label pb-1" for="kota">
                        <span class="label-text font-medium text-gray-700">Kota</span>
                    </label>
                    <select name="kota" id="kota" class="select select-bordered w-full text-sm">
                        <option value="">Semua Kota</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" @selected(request('kota') === $city)>
                                {{ $city }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Sort --}}
                <div class="form-control">
                    <label class="label pb-1" for="sort">
                        <span class="label-text font-medium text-gray-700">Urutkan</span>
                    </label>
                    <select name="sort" id="sort" class="select select-bordered w-full text-sm">
                        <option value="asc" @selected(request('sort', 'asc') === 'asc')>
                            A &ndash; Z
                        </option>
                        <option value="desc" @selected(request('sort') === 'desc')>
                            Z &ndash; A
                        </option>
                    </select>
                </div>

                {{-- Action Buttons --}}
                <div class="form-control">
                    <label class="label pb-1">
                        <span class="label-text font-medium text-transparent select-none">Aksi</span>
                    </label>
                    <div class="flex gap-2">
                        <button type="submit" class="btn btn-primary flex-1 text-sm gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('admin.lokasis.index') }}" class="btn btn-outline text-sm gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <polyline points="1 4 1 10 7 10"/>
                                <path d="M3.51 15a9 9 0 1 0 .49-3.85"/>
                            </svg>
                            Reset
                        </a>
                    </div>
                </div>

            </div>
        </form>
    </div>

    {{-- ===================================================== --}}
    {{-- Lokasi Table                                          --}}
    {{-- ===================================================== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Table meta + Bulk Toolbar --}}
        <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
            <p class="text-sm text-gray-500">
                Menampilkan
                <span class="font-semibold text-gray-700">{{ $lokasis->firstItem() ?? 0 }}</span>
                &ndash;
                <span class="font-semibold text-gray-700">{{ $lokasis->lastItem() ?? 0 }}</span>
                dari
                <span class="font-semibold text-gray-700">{{ $lokasis->total() }}</span>
                lokasi
            </p>

            {{-- Bulk Action Toolbar (hidden by default) --}}
            <div id="bulk-toolbar" class="hidden items-center gap-2">
                <span id="bulk-count-label"
                      class="text-sm font-semibold text-gray-700 bg-red-50 border border-red-200
                             text-red-700 px-3 py-1 rounded-full">
                    0 dipilih
                </span>
                <button type="button"
                        id="bulk-delete-btn"
                        class="btn btn-error btn-sm gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                        <path d="M10 11v6M14 11v6"/>
                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                    </svg>
                    Hapus yang Dipilih
                </button>
                <button type="button"
                        id="bulk-deselect-btn"
                        class="btn btn-ghost btn-sm text-gray-500 gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"/>
                        <line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                    Batalkan Pilihan
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-zebra w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3 w-10">
                            <input type="checkbox" id="select-all"
                                   class="checkbox checkbox-sm checkbox-error"
                                   title="Pilih semua">
                        </th>
                        <th class="px-4 py-3">Nama Lokasi</th>
                        <th class="px-4 py-3">Kota / Provinsi</th>
                        <th class="px-4 py-3">Alamat</th>
                        <th class="px-4 py-3 text-center">Kapasitas</th>
                        <th class="px-4 py-3 text-center">Dipakai Event</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($lokasis as $lokasi)
                    <tr class="hover:bg-blue-50/40 transition-colors duration-150 lokasi-row"
                        data-id="{{ $lokasi->id }}">

                        {{-- Checkbox --}}
                        <td class="px-4 py-3">
                            <input type="checkbox"
                                   class="checkbox checkbox-sm checkbox-error row-checkbox"
                                   value="{{ $lokasi->id }}"
                                   aria-label="Pilih lokasi {{ $lokasi->nama_lokasi }}">
                        </td>

                        {{-- Nama --}}
                        <td class="px-4 py-3">
                            <div class="font-semibold text-gray-900 max-w-xs truncate" title="{{ $lokasi->nama_lokasi }}">
                                {{ $lokasi->nama_lokasi }}
                            </div>
                        </td>

                        {{-- Kota / Provinsi --}}
                        <td class="px-4 py-3 text-gray-600">
                            <div class="flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-gray-400 shrink-0"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span>{{ $lokasi->kota }}, {{ $lokasi->provinsi }}</span>
                            </div>
                        </td>

                        {{-- Alamat --}}
                        <td class="px-4 py-3 text-gray-600 max-w-[220px]">
                            <span class="truncate block" title="{{ $lokasi->alamat }}">{{ $lokasi->alamat }}</span>
                        </td>

                        {{-- Kapasitas --}}
                        <td class="px-4 py-3 text-center">
                            @if($lokasi->kapasitas)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium
                                             bg-purple-50 text-purple-700 border border-purple-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                    {{ number_format($lokasi->kapasitas) }}
                                </span>
                            @else
                                <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>

                        {{-- Events Count --}}
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium
                                         {{ $lokasi->events_count > 0 ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'bg-gray-100 text-gray-500' }}">
                                {{ $lokasi->events_count }}
                                {{ $lokasi->events_count === 1 ? 'event' : 'events' }}
                            </span>
                        </td>

                        {{-- Actions --}}
                        <td class="px-4 py-3">
                            <div class="flex justify-center items-center gap-1.5">
                                {{-- View --}}
                                <a href="{{ route('admin.lokasis.show', $lokasi) }}"
                                   class="btn btn-xs btn-info gap-1" title="Lihat Detail">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    View
                                </a>

                                {{-- Edit --}}
                                <a href="{{ route('admin.lokasis.edit', $lokasi) }}"
                                   class="btn btn-xs btn-warning gap-1" title="Edit Lokasi">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form method="POST"
                                      action="{{ route('admin.lokasis.destroy', $lokasi) }}"
                                      id="delete-form-{{ $lokasi->id }}"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="button"
                                        class="btn btn-xs btn-error gap-1"
                                        title="Hapus Lokasi"
                                        onclick="confirmDelete({{ $lokasi->id }}, '{{ addslashes($lokasi->nama_lokasi) }}')">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                            <path d="M10 11v6M14 11v6"/>
                                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="flex flex-col items-center justify-center py-16 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 mb-3 opacity-30"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <p class="text-base font-medium">Belum ada data lokasi</p>
                                <p class="text-sm mt-1">Coba ubah filter atau tambahkan lokasi baru.</p>
                                <a href="{{ route('admin.lokasis.create') }}" class="btn btn-primary btn-sm mt-4 gap-1">
                                    + Tambah Lokasi Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- ===================================================== --}}
    {{-- Pagination                                            --}}
    {{-- ===================================================== --}}
    @if($lokasis->hasPages())
        <div class="mt-5 flex items-center justify-between flex-wrap gap-3">
            <p class="text-sm text-gray-500">
                Halaman <span class="font-semibold">{{ $lokasis->currentPage() }}</span>
                dari <span class="font-semibold">{{ $lokasis->lastPage() }}</span>
            </p>
            <div>
                {{ $lokasis->appends(request()->except('page'))->links() }}
            </div>
        </div>
    @endif

    {{-- ===================================================== --}}
    {{-- Delete Confirmation Modal (single)                    --}}
    {{-- ===================================================== --}}
    <dialog id="delete_confirm_modal" class="modal">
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
                    Anda akan menghapus lokasi
                    <span id="delete_lokasi_name" class="font-semibold text-gray-800"></span>.
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-action justify-center gap-3 mt-2">
                <button type="button" class="btn btn-outline" onclick="delete_confirm_modal.close()">
                    Batal
                </button>
                <button type="button" id="confirm_delete_btn" class="btn btn-error gap-1">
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

    {{-- ===================================================== --}}
    {{-- Bulk Delete Confirmation Modal                        --}}
    {{-- ===================================================== --}}
    <dialog id="bulk_delete_modal" class="modal">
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
                <h3 class="text-lg font-bold text-gray-900">Hapus Lokasi Terpilih?</h3>
                <p class="text-sm text-gray-500">
                    Anda akan menghapus
                    <span id="bulk_delete_count" class="font-bold text-red-600">0</span>
                    lokasi sekaligus. Lokasi yang masih dipakai event akan dilewati.
                    Tindakan ini <strong>tidak dapat dibatalkan</strong>.
                </p>
            </div>
            <div class="modal-action justify-center gap-3 mt-2">
                <button type="button" class="btn btn-outline" onclick="bulk_delete_modal.close()">
                    Batal
                </button>
                <button type="button" id="confirm_bulk_delete_btn" class="btn btn-error gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    </svg>
                    Ya, Hapus Semua
                </button>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

    {{-- Hidden form for bulk delete (submitted via JS) --}}
    <form id="bulk-delete-form"
          method="POST"
          action="{{ route('admin.lokasis.bulk-destroy') }}"
          class="hidden">
        @csrf
        @method('DELETE')
        {{-- IDs injected by JS --}}
    </form>

@endsection

@push('scripts')
<script>
    // ─────────────────────────────────────────────
    // Single delete
    // ─────────────────────────────────────────────
    let pendingDeleteId = null;

    function confirmDelete(id, name) {
        pendingDeleteId = id;
        document.getElementById('delete_lokasi_name').textContent = name;
        document.getElementById('delete_confirm_modal').showModal();
    }

    document.getElementById('confirm_delete_btn').addEventListener('click', function () {
        if (pendingDeleteId) {
            document.getElementById('delete-form-' + pendingDeleteId).submit();
        }
    });

    // ─────────────────────────────────────────────
    // Bulk delete
    // ─────────────────────────────────────────────
    const selectAll      = document.getElementById('select-all');
    const bulkToolbar    = document.getElementById('bulk-toolbar');
    const bulkCountLabel = document.getElementById('bulk-count-label');
    const bulkDeleteBtn  = document.getElementById('bulk-delete-btn');
    const bulkDeselect   = document.getElementById('bulk-deselect-btn');
    const bulkCount      = document.getElementById('bulk_delete_count');
    const bulkForm       = document.getElementById('bulk-delete-form');

    function getChecked() {
        return [...document.querySelectorAll('.row-checkbox:checked')];
    }

    function updateToolbar() {
        const checked = getChecked();
        const count   = checked.length;

        if (count > 0) {
            bulkToolbar.classList.remove('hidden');
            bulkToolbar.classList.add('flex');
            bulkCountLabel.textContent = count + ' dipilih';
        } else {
            bulkToolbar.classList.add('hidden');
            bulkToolbar.classList.remove('flex');
        }

        const allBoxes = document.querySelectorAll('.row-checkbox');
        if (allBoxes.length > 0 && count === allBoxes.length) {
            selectAll.checked       = true;
            selectAll.indeterminate = false;
        } else if (count === 0) {
            selectAll.checked       = false;
            selectAll.indeterminate = false;
        } else {
            selectAll.checked       = false;
            selectAll.indeterminate = true;
        }

        document.querySelectorAll('.lokasi-row').forEach(row => {
            const cb = row.querySelector('.row-checkbox');
            if (cb && cb.checked) {
                row.classList.add('bg-red-50/60');
                row.classList.remove('hover:bg-blue-50/40');
            } else {
                row.classList.remove('bg-red-50/60');
                row.classList.add('hover:bg-blue-50/40');
            }
        });
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.row-checkbox').forEach(cb => {
                cb.checked = selectAll.checked;
            });
            updateToolbar();
        });
    }

    document.querySelectorAll('.row-checkbox').forEach(cb => {
        cb.addEventListener('change', updateToolbar);
    });

    if (bulkDeselect) {
        bulkDeselect.addEventListener('click', function () {
            document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = false);
            if (selectAll) selectAll.checked = false;
            updateToolbar();
        });
    }

    if (bulkDeleteBtn) {
        bulkDeleteBtn.addEventListener('click', function () {
            const count = getChecked().length;
            if (count === 0) return;
            bulkCount.textContent = count;
            document.getElementById('bulk_delete_modal').showModal();
        });
    }

    document.getElementById('confirm_bulk_delete_btn').addEventListener('click', function () {
        const checked = getChecked();
        if (checked.length === 0) return;

        bulkForm.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());

        checked.forEach(cb => {
            const input  = document.createElement('input');
            input.type   = 'hidden';
            input.name   = 'ids[]';
            input.value  = cb.value;
            bulkForm.appendChild(input);
        });

        bulkForm.submit();
    });
</script>
@endpush
