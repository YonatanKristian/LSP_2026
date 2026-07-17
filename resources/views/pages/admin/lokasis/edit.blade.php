@extends('layouts.admin_layouts')

@section('title', 'Edit Lokasi – ' . $lokasi->nama_lokasi)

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
        <div>
            <h2 class="text-xl font-bold text-gray-900">Edit Lokasi</h2>
            <p class="text-xs text-gray-500 mt-0.5">Perbarui informasi lokasi / venue event.</p>
        </div>
    </div>

    {{-- ===================================================== --}}
    {{-- Warning Alert: Is Used by Events                       --}}
    {{-- ===================================================== --}}
    @if($isUsed)
        <div role="alert" class="alert alert-info mb-5 flex items-start gap-3 shadow-sm border border-blue-200 bg-blue-50/50 text-blue-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 shrink-0 mt-0.5 text-blue-600" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="16" x2="12" y2="12"/>
                <line x1="12" y1="8" x2="12.01" y2="8"/>
            </svg>
            <div>
                <span class="font-bold block text-sm">Informasi</span>
                <span class="text-xs">Lokasi ini saat ini sedang digunakan oleh event yang aktif. Silakan lakukan perubahan dengan hati-hati.</span>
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
    <form method="POST" action="{{ route('admin.lokasis.update', $lokasi) }}" id="lokasi-form">
        @csrf
        @method('PUT')

        {{-- ------------------------------------------------- --}}
        {{-- Card: Informasi Lokasi                             --}}
        {{-- ------------------------------------------------- --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-5">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                <h3 class="font-semibold text-gray-800">Informasi Lokasi / Venue</h3>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    {{-- 1. Nama Lokasi --}}
                    <div class="space-y-2 md:col-span-2">
                        <label class="block" for="nama_lokasi">
                            <span class="text-sm font-medium text-gray-700">Nama Lokasi / Gedung</span>
                            <span class="text-error ml-0.5">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_lokasi"
                            id="nama_lokasi"
                            value="{{ old('nama_lokasi', $lokasi->nama_lokasi) }}"
                            placeholder="Contoh: Jakarta Convention Center (JCC) atau Stadion Utama GBK"
                            class="input input-bordered w-full @error('nama_lokasi') input-error @enderror"
                            required>
                        @error('nama_lokasi')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 2. Kota --}}
                    <div class="space-y-2">
                        <label class="block" for="kota">
                            <span class="text-sm font-medium text-gray-700">Kota / Kabupaten</span>
                            <span class="text-error ml-0.5">*</span>
                        </label>
                        <input
                            type="text"
                            name="kota"
                            id="kota"
                            value="{{ old('kota', $lokasi->kota) }}"
                            placeholder="Contoh: Jakarta Pusat"
                            class="input input-bordered w-full @error('kota') input-error @enderror"
                            required>
                        @error('kota')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 3. Provinsi --}}
                    <div class="space-y-2">
                        <label class="block" for="provinsi">
                            <span class="text-sm font-medium text-gray-700">Provinsi</span>
                            <span class="text-error ml-0.5">*</span>
                        </label>
                        <input
                            type="text"
                            name="provinsi"
                            id="provinsi"
                            value="{{ old('provinsi', $lokasi->provinsi) }}"
                            placeholder="Contoh: DKI Jakarta"
                            class="input input-bordered w-full @error('provinsi') input-error @enderror"
                            required>
                        @error('provinsi')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 4. Kapasitas --}}
                    <div class="space-y-2">
                        <label class="block" for="kapasitas">
                            <span class="text-sm font-medium text-gray-700">Kapasitas Maksimal (Orang)</span>
                            <span class="text-gray-400 text-xs font-normal">(Opsional)</span>
                        </label>
                        <input
                            type="number"
                            name="kapasitas"
                            id="kapasitas"
                            value="{{ old('kapasitas', $lokasi->kapasitas) }}"
                            placeholder="Contoh: 5000"
                            class="input input-bordered w-full @error('kapasitas') input-error @enderror"
                            min="1">
                        @error('kapasitas')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 5. Alamat Lengkap --}}
                    <div class="space-y-2 md:col-span-2">
                        <label class="block" for="alamat">
                            <span class="text-sm font-medium text-gray-700">Alamat Lengkap</span>
                            <span class="text-error ml-0.5">*</span>
                        </label>
                        <textarea
                            name="alamat"
                            id="alamat"
                            rows="3"
                            placeholder="Tuliskan alamat lengkap jalan, nomor, RT/RW, dan kode pos..."
                            class="textarea textarea-bordered w-full @error('alamat') textarea-error @enderror"
                            required>{{ old('alamat', $lokasi->alamat) }}</textarea>
                        @error('alamat')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- 6. Deskripsi / Catatan Tambahan --}}
                    <div class="space-y-2 md:col-span-2">
                        <label class="block" for="deskripsi">
                            <span class="text-sm font-medium text-gray-700">Deskripsi / Catatan Tambahan</span>
                            <span class="text-gray-400 text-xs font-normal">(Opsional)</span>
                        </label>
                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            rows="4"
                            placeholder="Informasi tambahan seperti fasilitas, akses parkir, atau petunjuk arah ke venue..."
                            class="textarea textarea-bordered w-full @error('deskripsi') textarea-error @enderror">{{ old('deskripsi', $lokasi->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <p class="text-error text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Action buttons --}}
        <div class="flex items-center justify-end gap-3 mb-10">
            <a href="{{ route('admin.lokasis.index') }}" class="btn btn-outline">
                Batal
            </a>
            <button type="submit" class="btn btn-primary gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/>
                    <polyline points="7 3 7 8 15 8"/>
                </svg>
                Simpan Perubahan
            </button>
        </div>
    </form>

@endsection
