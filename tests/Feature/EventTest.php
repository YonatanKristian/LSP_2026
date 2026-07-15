<?php

use App\Models\User;
use App\Models\Kategori;
use App\Models\Event;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('admin can access create event page', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($admin)
        ->get('/admin/events/create');

    $response->assertOk();
    $response->assertSee('Tambah Event');
});

test('admin can create event with tickets and image', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['role' => 'admin']);
    $kategori = Kategori::create(['nama' => 'Music']);
    $file = UploadedFile::fake()->create('event_banner.jpg', 100, 'image/jpeg');

    $response = $this
        ->actingAs($admin)
        ->post('/admin/events', [
            'judul' => 'Konser Rock Akbar',
            'deskripsi' => 'Konser rock terbesar tahun ini.',
            'lokasi' => 'Gelora Bung Karno, Jakarta',
            'kategori_id' => $kategori->id,
            'tanggal_waktu' => now()->addDays(7)->format('Y-m-d H:i:s'),
            'gambar' => $file,
            'tikets' => [
                [
                    'tipe' => 'reguler',
                    'harga' => 150000,
                    'stok' => 500,
                ],
                [
                    'tipe' => 'premium',
                    'harga' => 500000,
                    'stok' => 100,
                ]
            ]
        ]);

    // Verify redirect to index with success message
    $response->assertRedirect(route('admin.events.index'));
    $response->assertSessionHas('success', 'Event berhasil ditambahkan.');

    // Verify data saved in events table
    $this->assertDatabaseHas('events', [
        'judul' => 'Konser Rock Akbar',
        'deskripsi' => 'Konser rock terbesar tahun ini.',
        'lokasi' => 'Gelora Bung Karno, Jakarta',
        'kategori_id' => $kategori->id,
    ]);

    // Retrieve created event to check image and tickets
    $event = Event::where('judul', 'Konser Rock Akbar')->first();
    expect($event)->not->toBeNull();

    // Verify image uploaded to storage
    expect($event->gambar)->not->toBe('konser.jpg');
    Storage::disk('public')->assertExists($event->gambar);

    // Verify database has tickets
    $this->assertDatabaseHas('tikets', [
        'event_id' => $event->id,
        'tipe' => 'reguler',
        'harga' => 150000,
        'stok' => 500,
    ]);

    $this->assertDatabaseHas('tikets', [
        'event_id' => $event->id,
        'tipe' => 'premium',
        'harga' => 500000,
        'stok' => 100,
    ]);
});

test('admin can view event list, search, filter and sort', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $kategori1 = Kategori::create(['nama' => 'Music']);
    $kategori2 = Kategori::create(['nama' => 'Sports']);

    // Create events with different attributes
    $event1 = Event::create([
        'user_id' => $admin->id,
        'kategori_id' => $kategori1->id,
        'judul' => 'Rock Concert',
        'deskripsi' => 'A great concert.',
        'lokasi' => 'Jakarta Stadium',
        'gambar' => 'konser.jpg',
        'tanggal_waktu' => now()->addDays(5),
    ]);

    $event2 = Event::create([
        'user_id' => $admin->id,
        'kategori_id' => $kategori2->id,
        'judul' => 'Football Match',
        'deskripsi' => 'A great match.',
        'lokasi' => 'Bandung Stadium',
        'gambar' => 'konser.jpg',
        'tanggal_waktu' => now()->subHours(1),
    ]);

    $event3 = Event::create([
        'user_id' => $admin->id,
        'kategori_id' => $kategori1->id,
        'judul' => 'Jazz Night',
        'deskripsi' => 'A sweet night.',
        'lokasi' => 'Surabaya Club',
        'gambar' => 'konser.jpg',
        'tanggal_waktu' => now()->subDays(2),
    ]);

    // Create 10 more events in Sports to trigger pagination (13 total)
    for ($i = 0; $i < 10; $i++) {
        Event::create([
            'user_id' => $admin->id,
            'kategori_id' => $kategori2->id,
            'judul' => "Extra Event $i",
            'deskripsi' => 'Extra description.',
            'lokasi' => 'Anywhere',
            'gambar' => 'konser.jpg',
            'tanggal_waktu' => now()->addDays($i + 10),
        ]);
    }

    // 1. Verification: List & Pagination
    $response = $this->actingAs($admin)->get('/admin/events');
    $response->assertOk();
    $response->assertSee('Rock Concert');
    $response->assertSee('Football Match');
    $response->assertSee('Halaman');
    $response->assertSee('dari');

    // 2. Verification: Search by title
    $responseSearch = $this->actingAs($admin)->get('/admin/events?search=Jazz');
    $responseSearch->assertOk();
    $responseSearch->assertSee('Jazz Night');
    $responseSearch->assertDontSee('Rock Concert');
    $responseSearch->assertDontSee('Football Match');

    // 3. Verification: Filter by category
    $responseFilter = $this->actingAs($admin)->get('/admin/events?kategori_id=' . $kategori1->id);
    $responseFilter->assertOk();
    $responseFilter->assertSee('Rock Concert');
    $responseFilter->assertSee('Jazz Night');
    $responseFilter->assertDontSee('Football Match');

    // 4. Verification: Sort Ascending on Category 1 (Oldest to Newest)
    // Order: Jazz Night (-2 days) -> Rock Concert (+5 days)
    $responseSortAsc = $this->actingAs($admin)->get('/admin/events?kategori_id=' . $kategori1->id . '&sort=asc');
    $responseSortAsc->assertOk();
    $responseSortAsc->assertSeeInOrder(['Jazz Night', 'Rock Concert']);

    // 5. Verification: Sort Descending on Category 1 (Newest to Oldest)
    // Order: Rock Concert (+5 days) -> Jazz Night (-2 days)
    $responseSortDesc = $this->actingAs($admin)->get('/admin/events?kategori_id=' . $kategori1->id . '&sort=desc');
    $responseSortDesc->assertOk();
    $responseSortDesc->assertSeeInOrder(['Rock Concert', 'Jazz Night']);

    // 6. Verification: Status badges
    $responseStatus = $this->actingAs($admin)->get('/admin/events');
    $responseStatus->assertSee('Upcoming');
    $responseStatus->assertSee('Ongoing');
    $responseStatus->assertSee('Completed');
});

test('admin can update event and load existing tickets', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $kategori1 = Kategori::create(['nama' => 'Music']);
    $kategori2 = Kategori::create(['nama' => 'Theater']);

    $event = Event::create([
        'user_id' => $admin->id,
        'kategori_id' => $kategori1->id,
        'judul' => 'Opera Night',
        'deskripsi' => 'Beautiful Opera.',
        'lokasi' => 'Theater A',
        'gambar' => 'konser.jpg',
        'tanggal_waktu' => now()->addDays(5),
    ]);

    $ticket = $event->tikets()->create([
        'tipe' => 'reguler',
        'harga' => 100000,
        'stok' => 50,
    ]);

    // 1. Visit edit page and verify pre-population
    $response = $this->actingAs($admin)->get("/admin/events/{$event->id}/edit");
    $response->assertOk();
    $response->assertSee('Opera Night');
    $response->assertSee('Theater A');
    $response->assertSee('reguler');

    // 2. Submit update with new info and an additional ticket
    $responseUpdate = $this->actingAs($admin)->put("/admin/events/{$event->id}", [
        'judul' => 'Opera Night Updated',
        'deskripsi' => 'Beautiful Opera Updated.',
        'lokasi' => 'Theater B',
        'kategori_id' => $kategori2->id,
        'tanggal_waktu' => now()->addDays(6)->format('Y-m-d H:i:s'),
        'tikets' => [
            // Existing ticket (updated)
            [
                'id' => $ticket->id,
                'tipe' => 'reguler',
                'harga' => 120000,
                'stok' => 60,
            ],
            // New ticket
            [
                'tipe' => 'premium',
                'harga' => 300000,
                'stok' => 20,
            ]
        ]
    ]);

    $responseUpdate->assertRedirect(route('admin.events.index'));
    $responseUpdate->assertSessionHas('success', 'Event berhasil diperbarui.');

    // 3. Verify data updated in db
    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'judul' => 'Opera Night Updated',
        'lokasi' => 'Theater B',
        'kategori_id' => $kategori2->id,
    ]);

    $this->assertDatabaseHas('tikets', [
        'id' => $ticket->id,
        'harga' => 120000,
        'stok' => 60,
    ]);

    // 4. Verify new ticket saved
    $this->assertDatabaseHas('tikets', [
        'event_id' => $event->id,
        'tipe' => 'premium',
        'harga' => 300000,
        'stok' => 20,
    ]);
});

test('admin can delete event without sales', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $kategori = Kategori::create(['nama' => 'Conference']);

    $event = Event::create([
        'user_id' => $admin->id,
        'kategori_id' => $kategori->id,
        'judul' => 'Tech Conf 2026',
        'deskripsi' => 'Innovative conference.',
        'lokasi' => 'Convention Hall',
        'gambar' => 'konser.jpg',
        'tanggal_waktu' => now()->addDays(10),
    ]);

    $ticket = $event->tikets()->create([
        'tipe' => 'reguler',
        'harga' => 100000,
        'stok' => 100,
    ]);

    $response = $this->actingAs($admin)->delete("/admin/events/{$event->id}");

    $response->assertRedirect(route('admin.events.index'));
    $response->assertSessionHas('success', 'Event berhasil dihapus.');

    $this->assertDatabaseMissing('events', ['id' => $event->id]);
    $this->assertDatabaseMissing('tikets', ['id' => $ticket->id]);
});

test('admin cannot delete event that has sales', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $kategori = Kategori::create(['nama' => 'Festival']);

    $event = Event::create([
        'user_id' => $admin->id,
        'kategori_id' => $kategori->id,
        'judul' => 'Food Festival',
        'deskripsi' => 'Yummy festival.',
        'lokasi' => 'Town Square',
        'gambar' => 'konser.jpg',
        'tanggal_waktu' => now()->addDays(12),
    ]);

    $ticket = $event->tikets()->create([
        'tipe' => 'reguler',
        'harga' => 50000,
        'stok' => 100,
    ]);

    // Simulate sale
    \App\Models\Order::create([
        'user_id' => $admin->id,
        'event_id' => $event->id,
        'order_date' => now(),
        'total_harga' => 50000,
    ]);

    $response = $this->actingAs($admin)->from('/admin/events')->delete("/admin/events/{$event->id}");

    $response->assertRedirect();
    $response->assertSessionHas('error', 'Event sudah memiliki penjualan.');

    $this->assertDatabaseHas('events', ['id' => $event->id]);
});
