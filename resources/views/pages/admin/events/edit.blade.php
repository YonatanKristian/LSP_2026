@extends('layouts.admin_layouts')

@section('title', 'Edit Event')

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
        <div>
            <h2 class="text-xl font-bold text-gray-900">Edit Event</h2>
            <p class="text-xs text-gray-500 mt-0.5">Perbarui informasi event dan daftar tiket.</p>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- Warning Alert: Has Sales                              --}}
    {{-- ===================================================== --}}
    @if($hasSales)
        <div role="alert" class="alert alert-warning mb-5 flex items-start gap-3 shadow-sm border border-warning/20">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 mt-0.5 text-warning-content" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                <line x1="12" y1="9" x2="12" y2="13"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <div>
                <span class="font-bold block text-sm">Peringatan</span>
                <span class="text-xs">Event ini sudah memiliki penjualan tiket. Beberapa field mungkin tidak dapat diubah.</span>
            </div>
        </div>
    @endif

    {{-- ===================================================== --}}
    {{-- Validation Errors                                     --}}
    {{-- ===================================================== --}}
    @if($errors->any())
        <div role="alert" class="alert alert-error mb-5">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="8" x2="12" y2="12"/>
                <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <div>
                <p class="font-semibold mb-1">Terdapat kesalahan pada form:</p>
                <ul class="list-disc list-inside text-sm space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- ===================================================== --}}
    {{-- Main Form                                             --}}
    {{-- ===================================================== --}}
    <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data" id="event-form">
        @csrf
        @method('PUT')

        {{-- ------------------------------------------------- --}}
        {{-- Card: Informasi Event                              --}}
        {{-- ------------------------------------------------- --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-5">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8" y1="2" x2="8" y2="6"/>
                    <line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <h3 class="font-semibold text-gray-800">Informasi Event</h3>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- 1. Judul Event --}}
                    <div class="space-y-2">
                        <label class="block" for="judul">
                            <span class="text-sm font-medium text-gray-700">Judul Event</span>
                            <span class="text-error ml-0.5">*</span>
                        </label>
                        <input
                            type="text"
                            name="judul"
                            id="judul"
                            value="{{ old('judul', $event->judul) }}"
                            placeholder="Contoh: Konser Musik Nusantara 2025"
                            class="input input-bordered w-full @error('judul') input-error @enderror"
                            required>
                        @error('judul')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 2. Kategori --}}
                    <div class="space-y-2">
                        <label class="block" for="kategori_id">
                            <span class="text-sm font-medium text-gray-700">Kategori</span>
                            <span class="text-error ml-0.5">*</span>
                        </label>
                        <select
                            name="kategori_id"
                            id="kategori_id"
                            class="select select-bordered w-full @error('kategori_id') select-error @enderror"
                            required>
                            <option value="" disabled>-- Pilih Kategori --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}"
                                    @selected(old('kategori_id', $event->kategori_id) == $kategori->id)>
                                    {{ $kategori->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 3. Lokasi --}}
                    <div class="space-y-2">
                        <label class="block" for="lokasi_id">
                            <span class="text-sm font-medium text-gray-700">Lokasi / Venue</span>
                            <span class="text-error ml-0.5">*</span>
                        </label>
                        <select
                            name="lokasi_id"
                            id="lokasi_id"
                            class="select select-bordered w-full @error('lokasi_id') select-error @enderror"
                            required>
                            <option value="" disabled>-- Pilih Lokasi --</option>
                            @if(!$event->lokasi_id && $event->lokasi)
                                <option value="" selected>{{ $event->lokasi }}</option>
                            @endif
                            @foreach($lokasis as $lokasi)
                                <option value="{{ $lokasi->id }}"
                                    @selected(old('lokasi_id', $event->lokasi_id) == $lokasi->id)>
                                    {{ $lokasi->nama_lokasi }} ({{ $lokasi->kota }})
                                </option>
                            @endforeach
                        </select>
                        @error('lokasi_id')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 4. Tanggal & Waktu --}}
                    <div class="space-y-2">
                        <label class="block" for="tanggal_waktu">
                            <span class="text-sm font-medium text-gray-700">Tanggal &amp; Waktu</span>
                            <span class="text-error ml-0.5">*</span>
                            @if($hasSales)
                                <span class="text-warning text-xs font-semibold ml-1 inline-flex items-center gap-0.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                    (Tidak dapat diubah karena sudah ada penjualan)
                                </span>
                            @endif
                        </label>

                        @if($hasSales)
                            {{-- Visible input (disabled) --}}
                            <input
                                type="datetime-local"
                                id="tanggal_waktu_display"
                                value="{{ old('tanggal_waktu', $event->tanggal_waktu->format('Y-m-d\TH:i')) }}"
                                class="input input-bordered w-full bg-gray-100 text-gray-500 cursor-not-allowed"
                                disabled>
                            {{-- Hidden input to actually submit the value to pass backend validation --}}
                            <input
                                type="hidden"
                                name="tanggal_waktu"
                                value="{{ old('tanggal_waktu', $event->tanggal_waktu->format('Y-m-d\TH:i')) }}">
                        @else
                            <input
                                type="datetime-local"
                                name="tanggal_waktu"
                                id="tanggal_waktu"
                                value="{{ old('tanggal_waktu', $event->tanggal_waktu->format('Y-m-d\TH:i')) }}"
                                min="{{ now()->format('Y-m-d\TH:i') }}"
                                class="input input-bordered w-full @error('tanggal_waktu') input-error @enderror"
                                required>
                        @endif

                        @error('tanggal_waktu')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 5. Gambar (Image Section) --}}
                    <div class="space-y-2">
                        <label class="block" for="gambar">
                            <span class="text-sm font-medium text-gray-700">Pilih Gambar Baru</span>
                            <span class="text-gray-400 text-xs font-normal ml-1">(opsional, maks. 2MB)</span>
                        </label>
                        <input
                            type="file"
                            name="gambar"
                            id="gambar"
                            accept="image/jpg,image/jpeg,image/png"
                            class="file-input file-input-bordered w-full @error('gambar') file-input-error @enderror"
                            onchange="previewImage(event)">
                        <p class="text-gray-500 text-xs mt-1">💡 Kosongkan jika tidak ingin mengubah gambar</p>
                        @error('gambar')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 6. Image Preview Grid --}}
                    <div class="space-y-2">
                        <label class="block">
                            <span class="text-sm font-medium text-gray-700">Gambar Saat Ini &amp; Preview</span>
                        </label>
                        <div class="grid grid-cols-2 gap-4">
                            {{-- Current Image --}}
                            <div class="rounded-lg border border-gray-200 bg-gray-50 overflow-hidden flex flex-col">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 p-2 border-b bg-white text-center">Gambar Saat Ini</span>
                                <img src="{{ $event->image_url }}" alt="Gambar Saat Ini" class="w-full h-32 object-cover">
                            </div>
                            {{-- New Image Preview --}}
                            <div class="rounded-lg border border-gray-200 bg-gray-50 overflow-hidden flex flex-col">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 p-2 border-b bg-white text-center">Preview Gambar Baru</span>
                                <div id="image-preview-container" class="hidden w-full h-32 overflow-hidden">
                                    <img id="image-preview" src="#" alt="Preview Gambar Baru" class="w-full h-full object-cover">
                                </div>
                                <div id="image-placeholder" class="w-full h-32 flex flex-col items-center justify-center text-gray-400 gap-1 p-2 text-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 opacity-35" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <polyline points="21 15 16 10 5 21"/>
                                    </svg>
                                    <p class="text-[10px] leading-tight">Belum ada gambar baru</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 7. Deskripsi (span 2 columns) --}}
                    <div class="space-y-2 md:col-span-2">
                        <label class="block" for="deskripsi">
                            <span class="text-sm font-medium text-gray-700">Deskripsi</span>
                            <span class="text-error ml-0.5">*</span>
                        </label>
                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            rows="4"
                            placeholder="Deskripsikan event secara lengkap..."
                            class="textarea textarea-bordered w-full resize-y @error('deskripsi') textarea-error @enderror"
                            required>{{ old('deskripsi', $event->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- ------------------------------------------------- --}}
        {{-- Card: Tiket                                        --}}
        {{-- ------------------------------------------------- --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-6">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/>
                        <path d="M13 5v2M13 17v2M13 11v2"/>
                    </svg>
                    <h3 class="font-semibold text-gray-800">Daftar Tiket</h3>
                    <span id="tiket-count-badge"
                          class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-blue-100 text-blue-700
                                 text-xs font-bold">0</span>
                </div>
                <button type="button"
                        id="add-tiket-btn"
                        onclick="addTiket()"
                        class="btn btn-outline btn-primary btn-sm gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/>
                        <line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    Tambah Tiket
                </button>
            </div>

            <div class="p-6">

                {{-- Validation error for tikets array --}}
                @error('tikets')
                    <div class="alert alert-error mb-4 text-sm">{{ $message }}</div>
                @enderror

                {{-- Ticket cards container --}}
                <div id="tiket-container" class="space-y-4">
                    {{-- Ticket cards rendered by JS --}}
                </div>

                {{-- Empty state (shown when 0 tickets) --}}
                <div id="tiket-empty"
                     class="hidden flex flex-col items-center justify-center py-10 text-gray-400 border-2
                            border-dashed border-gray-200 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 mb-2 opacity-40" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/>
                    </svg>
                    <p class="text-sm">Belum ada tiket. Klik "Tambah Tiket" untuk menambahkan.</p>
                </div>

            </div>
        </div>

        {{-- ------------------------------------------------- --}}
        {{-- Form Actions                                       --}}
        {{-- ------------------------------------------------- --}}
        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.events.index') }}" class="btn btn-ghost">
                Batal
            </a>
            <button type="submit" class="btn btn-primary gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                Perbarui Event
            </button>
        </div>

    </form>

@endsection

@push('scripts')
<script>
    // =========================================================
    // Ticket counter & management
    // =========================================================
    let tiketIndex = 0;

    /**
     * Build the HTML for a single ticket card.
     */
    function buildTiketCard(index, ticketData = {}) {
        const id        = ticketData.id        ?? '';
        const tipe      = ticketData.tipe      ?? 'reguler';
        const harga     = ticketData.harga     ?? '';
        const stok      = ticketData.stok      ?? '';
        const hasSales  = ticketData.has_sales ?? false;

        let actionButtonHtml = '';
        if (hasSales) {
            actionButtonHtml = `
                <span class="badge badge-success text-[10px] font-bold uppercase tracking-wider px-2.5 py-1">
                    Sudah Terjual
                </span>
            `;
        } else {
            actionButtonHtml = `
                <button type="button"
                        onclick="removeTiket(${index})"
                        class="btn btn-ghost btn-xs text-error hover:bg-red-50 gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                         stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6"/>
                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                        <path d="M10 11v6M14 11v6"/>
                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                    </svg>
                    Hapus
                </button>
            `;
        }

        return `
        <div class="tiket-card rounded-xl border border-gray-200 bg-gray-50/60 overflow-hidden"
             id="tiket-card-${index}" data-index="${index}">

            <!-- Hidden input for ID to support editing existing tickets -->
            ${id ? `<input type="hidden" name="tikets[${index}][id]" value="${id}">` : ''}

            {{-- Card Header --}}
            <div class="flex items-center justify-between px-5 py-3
                        border-b border-gray-200 bg-white rounded-t-xl">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-blue-500 text-white text-xs font-bold
                                 flex items-center justify-center tiket-number">
                        ${getDisplayNumber(index)}
                    </span>
                    <span class="font-semibold text-gray-700 text-sm tiket-label">
                        Tiket #${getDisplayNumber(index)}
                    </span>
                </div>
                <div>
                    ${actionButtonHtml}
                </div>
            </div>

            {{-- Card Body --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-5">

                {{-- Tipe Tiket --}}
                <div class="space-y-2">
                    <label class="block" for="tikets_${index}_tipe">
                        <span class="text-sm font-medium text-gray-700">Tipe Tiket</span>
                        <span class="text-error ml-0.5">*</span>
                    </label>
                    <select
                        name="tikets[${index}][tipe]"
                        id="tikets_${index}_tipe"
                        class="select select-bordered w-full text-sm"
                        required>
                        <option value="reguler"  ${tipe === 'reguler'  ? 'selected' : ''}>Reguler</option>
                        <option value="premium"  ${tipe === 'premium'  ? 'selected' : ''}>Premium</option>
                    </select>
                </div>

                {{-- Harga --}}
                <div class="space-y-2">
                    <label class="block" for="tikets_${index}_harga">
                        <span class="text-sm font-medium text-gray-700">Harga (Rp)</span>
                        <span class="text-error ml-0.5">*</span>
                    </label>
                    <input
                        type="number"
                        name="tikets[${index}][harga]"
                        id="tikets_${index}_harga"
                        value="${harga}"
                        placeholder="0"
                        min="0"
                        step="1000"
                        class="input input-bordered w-full text-sm"
                        required>
                </div>

                {{-- Stok --}}
                <div class="space-y-2">
                    <label class="block" for="tikets_${index}_stok">
                        <span class="text-sm font-medium text-gray-700">Stok</span>
                        <span class="text-error ml-0.5">*</span>
                    </label>
                    <input
                        type="number"
                        name="tikets[${index}][stok]"
                        id="tikets_${index}_stok"
                        value="${stok}"
                        placeholder="0"
                        min="0"
                        class="input input-bordered w-full text-sm"
                        required>
                </div>

            </div>
        </div>`;
    }

    /**
     * Get the display number (sequential position among visible cards).
     */
    function getDisplayNumber(index) {
        const cards = document.querySelectorAll('.tiket-card');
        for (let i = 0; i < cards.length; i++) {
            if (parseInt(cards[i].dataset.index) === index) return i + 1;
        }
        return '?';
    }

    /**
     * Add a new ticket card.
     */
    function addTiket(ticketData = {}) {
        const container = document.getElementById('tiket-container');
        const emptyState = document.getElementById('tiket-empty');

        const div = document.createElement('div');
        div.innerHTML = buildTiketCard(tiketIndex, ticketData).trim();
        container.appendChild(div.firstChild);

        tiketIndex++;

        emptyState.classList.add('hidden');
        updateBadge();
        renumberCards();
    }

    /**
     * Remove a ticket card by its data-index.
     */
    function removeTiket(index) {
        const card = document.getElementById('tiket-card-' + index);
        if (card) {
            card.classList.add('opacity-0', 'scale-95', 'transition-all', 'duration-200');
            setTimeout(() => {
                card.remove();
                updateBadge();
                renumberCards();

                const remaining = document.querySelectorAll('.tiket-card').length;
                if (remaining === 0) {
                    document.getElementById('tiket-empty').classList.remove('hidden');
                }
            }, 200);
        }
    }

    /**
     * Renumber visible ticket cards sequentially.
     */
    function renumberCards() {
        const cards = document.querySelectorAll('.tiket-card');
        cards.forEach((card, i) => {
            const num     = i + 1;
            const badge   = card.querySelector('.tiket-number');
            const label   = card.querySelector('.tiket-label');
            if (badge) badge.textContent = num;
            if (label) label.textContent = 'Tiket #' + num;
        });
    }

    /**
     * Update the ticket count badge in the card header.
     */
    function updateBadge() {
        const count = document.querySelectorAll('.tiket-card').length;
        document.getElementById('tiket-count-badge').textContent = count;
    }

    // =========================================================
    // Image Preview
    // =========================================================
    function previewImage(event) {
        const file      = event.target.files[0];
        const preview   = document.getElementById('image-preview');
        const container = document.getElementById('image-preview-container');
        const placeholder = document.getElementById('image-placeholder');

        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
                container.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            container.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    }

    // =========================================================
    // Load existing tickets or repopulate old value on validation error
    // =========================================================
    @php
        $ticketsJson = $event->tikets->map(function($t) {
            return [
                'id' => $t->id,
                'tipe' => $t->tipe,
                'harga' => $t->harga,
                'stok' => $t->stok,
                'has_sales' => $t->detailOrders()->exists()
            ];
        })->toJson();
    @endphp

    @if(old('tikets'))
        @foreach(old('tikets') as $i => $tiket)
            addTiket({
                id:    '{{ $tiket['id']    ?? '' }}',
                tipe:  '{{ $tiket['tipe']  ?? 'reguler' }}',
                harga: '{{ $tiket['harga'] ?? '' }}',
                stok:  '{{ $tiket['stok']  ?? '' }}',
                has_sales: {{ !empty($tiket['id']) && $event->tikets->find($tiket['id'])?->detailOrders()->exists() ? 'true' : 'false' }}
            });
        @endforeach
    @else
        const existingTickets = {!! $ticketsJson !!};
        if (existingTickets.length > 0) {
            existingTickets.forEach(ticket => {
                addTiket(ticket);
            });
        } else {
            addTiket();
        }
    @endif
</script>
@endpush
