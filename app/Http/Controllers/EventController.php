<?php
    
    namespace App\Http\Controllers;

    use App\Models\Event;
    use App\Http\Requests\EventFormRequest;
    use Illuminate\Http\Request;
    use App\Models\Kategori;
    use App\Models\Lokasi;
    use App\Models\Tiket;
    use Illuminate\Support\Facades\Storage;


    class EventController extends Controller
    {
       
        public function index(Request $request)
        {
            $query = Event::with(['kategori', 'tikets', 'lokasiRelation']);

            // Filter kategori
            if ($request->filled('kategori_id')) {
                $query->where('kategori_id', $request->kategori_id);
            }

            // Search judul atau lokasi
            if ($request->filled('search')) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhereHas('lokasiRelation', function ($qr) use ($search) {
                        $qr->where('nama', 'like', "%{$search}%")
                           ->orWhere('kota', 'like', "%{$search}%");
                    });
                });
            }

            // Sorting
            $sort = $request->get('sort', 'asc');

            $events = $query
                ->orderBy('tanggal_waktu', $sort)
                ->paginate(10)
                ->withQueryString();

            $kategoris = Kategori::all();

            return view('pages.admin.events.index', compact('events', 'kategoris'));
        }

        public function create()
        {
            $kategoris = Kategori::all();
            $lokasis = Lokasi::all();

            return view('pages.admin.events.create', compact('kategoris', 'lokasis'));
        }

        public function store(EventFormRequest $request)
        {
            $validated = $request->validated();

            // Upload gambar
            if ($request->hasFile('gambar')) {
                $validated['gambar'] = $request->file('gambar')
                    ->store('events', 'public');
            } else {
                $validated['gambar'] = 'konser.jpg';
            }

            $validated['user_id'] = auth()->id();

            $event = Event::create([
                'judul'        => $validated['judul'],
                'deskripsi'    => $validated['deskripsi'],
                'lokasi'       => $validated['lokasi'] ?? ($validated['lokasi_id']
                                    ? Lokasi::find($validated['lokasi_id'])?->nama_lokasi
                                    : null),
                'lokasi_id'    => $validated['lokasi_id'] ?? null,
                'kategori_id'  => $validated['kategori_id'],
                'tanggal_waktu'=> $validated['tanggal_waktu'],
                'gambar'       => $validated['gambar'],
                'user_id'      => $validated['user_id'],
            ]);

            foreach ($validated['tikets'] as $tiket) {
                $event->tikets()->create($tiket);
            }

            return redirect()
                ->route('admin.events.index')
                ->with('success', 'Event berhasil ditambahkan.');
        }

        public function edit(Event $event)
        {
            $event->load('tikets');

            $kategoris = Kategori::all();
            $lokasis = Lokasi::all();

            $hasSales = $event->hasSales();

            return view(
                'pages.admin.events.edit',
                compact('event', 'kategoris', 'lokasis', 'hasSales')
            );
        }

        public function update(EventFormRequest $request, Event $event)
        {
            $validated = $request->validated();

            // Jika sudah ada penjualan, tanggal tidak boleh diubah
            if (
                $event->hasSales() &&
                $validated['tanggal_waktu'] != $event->tanggal_waktu
            ) {
                return back()->withErrors([
                    'tanggal_waktu' => 'Tanggal event tidak dapat diubah karena sudah memiliki penjualan.'
                ]);
            }

            // Upload gambar baru
            if ($request->hasFile('gambar')) {

                if ($event->gambar != 'konser.jpg') {
                    Storage::disk('public')->delete($event->gambar);
                }

                $validated['gambar'] = $request->file('gambar')
                    ->store('events', 'public');
            }

            $event->update($validated);

            // Update tiket
            $existingIds = [];

            foreach ($validated['tikets'] as $tiket) {

                if (!empty($tiket['id'])) {

                    $ticket = $event->tikets()->find($tiket['id']);

                    $ticket->update([
                        'tipe' => $tiket['tipe'],
                        'harga' => $tiket['harga'],
                        'stok' => $tiket['stok'],
                    ]);

                    $existingIds[] = $ticket->id;

                } else {

                    $new = $event->tikets()->create($tiket);

                    $existingIds[] = $new->id;
                }
            }

            if (!$event->hasSales()) {
                $event->tikets()
                    ->whereNotIn('id', $existingIds)
                    ->delete();
            }

            return redirect()
                ->route('admin.events.index')
                ->with('success', 'Event berhasil diperbarui.');
        }

        public function destroy(Event $event)
        {
            if ($event->hasSales()) {
                return back()->with('error', 'Event sudah memiliki penjualan.');
            }

            if ($event->gambar != 'konser.jpg') {
                Storage::disk('public')->delete($event->gambar);
            }

            $event->delete();

            return redirect()
                ->route('admin.events.index')
                ->with('success', 'Event berhasil dihapus.');
        }

        public function bulkDestroy(Request $request)
        {
            $ids = $request->input('ids', []);

            if (empty($ids)) {
                return back()->with('error', 'Tidak ada event yang dipilih.');
            }

            $events   = Event::whereIn('id', $ids)->get();
            $skipped  = 0;
            $deleted  = 0;

            foreach ($events as $event) {
                if ($event->hasSales()) {
                    $skipped++;
                    continue;
                }

                if ($event->gambar && $event->gambar !== 'konser.jpg') {
                    Storage::disk('public')->delete($event->gambar);
                }

                $event->delete();
                $deleted++;
            }

            if ($deleted === 0) {
                return back()->with('error', 'Semua event yang dipilih memiliki penjualan dan tidak dapat dihapus.');
            }

            $message = "{$deleted} event berhasil dihapus.";
            if ($skipped > 0) {
                $message .= " {$skipped} event dilewati karena sudah memiliki penjualan.";
            }

            return redirect()
                ->route('admin.events.index')
                ->with('success', $message);
        }

        public function adminShow(Event $event)
        {
            $event->load(['kategori', 'tikets']);

            $hasSales = $event->hasSales();

            return view(
                'pages.admin.events.show',
                compact('event', 'hasSales')
            );
        }

        public function show(Event $event)
        {
            $event->load(['kategori', 'tikets']);

            $relatedEvents = Event::where('kategori_id', $event->kategori_id)
                ->where('id', '!=', $event->id)
                ->where('tanggal_waktu', '>', now())
                ->take(4)
                ->get();

            return view(
                'pages.events.show',
                compact('event', 'relatedEvents')
            );
        }
    }