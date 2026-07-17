<?php

use App\Models\User;
use App\Models\Lokasi;
use App\Models\Event;
use App\Models\Kategori;

test('admin can access create lokasi page', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($admin)
        ->get('/admin/lokasis/create');

    $response->assertOk();
    $response->assertSee('Tambah Lokasi');
});

test('admin can create lokasi with valid data', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $response = $this
        ->actingAs($admin)
        ->post('/admin/lokasis', [
            'nama'      => 'Stadion Utama Gelora Bung Karno',
            'alamat'    => 'Jl. Pintu Satu Senayan, Gelora, Tanah Abang',
            'kota'      => 'Jakarta Pusat',
            'provinsi'  => 'DKI Jakarta',
            'kapasitas' => 77000,
            'deskripsi' => 'Stadion olahraga serbaguna terbesar di Indonesia.',
        ]);

    $response->assertRedirect(route('admin.lokasis.index'));
    $response->assertSessionHas('success', 'Lokasi berhasil ditambahkan.');

    $this->assertDatabaseHas('lokasis', [
        'nama'      => 'Stadion Utama Gelora Bung Karno',
        'kota'      => 'Jakarta Pusat',
        'kapasitas' => 77000,
    ]);
});

test('admin can view lokasi list, search, filter and sort', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    Lokasi::create([
        'nama'      => 'Gedung Pertemuan A',
        'alamat'    => 'Jl. Merdeka 12',
        'kota'      => 'Bandung',
        'provinsi'  => 'Jawa Barat',
        'kapasitas' => 1000,
    ]);

    Lokasi::create([
        'nama'      => 'Convention Hall B',
        'alamat'    => 'Jl. Sudirman 45',
        'kota'      => 'Jakarta',
        'provinsi'  => 'DKI Jakarta',
        'kapasitas' => 5000,
    ]);

    // Access index page
    $response = $this
        ->actingAs($admin)
        ->get('/admin/lokasis');
    $response->assertOk();
    $response->assertSee('Gedung Pertemuan A');
    $response->assertSee('Convention Hall B');

    // Test search
    $responseSearch = $this
        ->actingAs($admin)
        ->get('/admin/lokasis?search=Bandung');
    $responseSearch->assertOk();
    $responseSearch->assertSee('Gedung Pertemuan A');
    $responseSearch->assertDontSee('Convention Hall B');
});

test('admin can view lokasi detail page', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $lokasi = Lokasi::create([
        'nama'      => 'Gedung Pertemuan A',
        'alamat'    => 'Jl. Merdeka 12',
        'kota'      => 'Bandung',
        'provinsi'  => 'Jawa Barat',
        'kapasitas' => 1000,
    ]);

    $response = $this
        ->actingAs($admin)
        ->get("/admin/lokasis/{$lokasi->id}");

    $response->assertOk();
    $response->assertSee('Gedung Pertemuan A');
    $response->assertSee('Bandung');
});

test('admin can update lokasi', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $lokasi = Lokasi::create([
        'nama'      => 'Gedung A',
        'alamat'    => 'Jl. Merdeka 12',
        'kota'      => 'Bandung',
        'provinsi'  => 'Jawa Barat',
        'kapasitas' => 1000,
    ]);

    $response = $this
        ->actingAs($admin)
        ->put("/admin/lokasis/{$lokasi->id}", [
            'nama'      => 'Gedung A Updated',
            'alamat'    => 'Jl. Merdeka Baru 15',
            'kota'      => 'Bandung',
            'provinsi'  => 'Jawa Barat',
            'kapasitas' => 1200,
            'deskripsi' => 'Gedung diperluas.',
        ]);

    $response->assertRedirect(route('admin.lokasis.index'));
    $response->assertSessionHas('success', 'Lokasi berhasil diperbarui.');

    $this->assertDatabaseHas('lokasis', [
        'id'        => $lokasi->id,
        'nama'      => 'Gedung A Updated',
        'kapasitas' => 1200,
    ]);
});

test('admin can delete lokasi without events', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $lokasi = Lokasi::create([
        'nama'      => 'Gedung A',
        'alamat'    => 'Jl. Merdeka 12',
        'kota'      => 'Bandung',
        'provinsi'  => 'Jawa Barat',
        'kapasitas' => 1000,
    ]);

    $response = $this
        ->actingAs($admin)
        ->delete("/admin/lokasis/{$lokasi->id}");

    $response->assertRedirect(route('admin.lokasis.index'));
    $response->assertSessionHas('success', 'Lokasi berhasil dihapus.');

    $this->assertDatabaseMissing('lokasis', [
        'id' => $lokasi->id,
    ]);
});

test('admin cannot delete lokasi that has events', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $kategori = Kategori::create(['nama' => 'Music']);
    
    $lokasi = Lokasi::create([
        'nama'      => 'Gedung A',
        'alamat'    => 'Jl. Merdeka 12',
        'kota'      => 'Bandung',
        'provinsi'  => 'Jawa Barat',
        'kapasitas' => 1000,
    ]);

    // Create an event that references this lokasi
    $event = Event::create([
        'user_id' => $admin->id,
        'kategori_id' => $kategori->id,
        'lokasi_id' => $lokasi->id,
        'lokasi' => 'Gedung A',
        'judul' => 'Konser Musik',
        'deskripsi' => 'Konser musik indie.',
        'tanggal_waktu' => now()->addDays(5),
        'gambar' => 'konser.jpg',
    ]);

    $response = $this
        ->actingAs($admin)
        ->from("/admin/lokasis/{$lokasi->id}")
        ->delete("/admin/lokasis/{$lokasi->id}");

    $response->assertRedirect("/admin/lokasis/{$lokasi->id}");
    $response->assertSessionHas('error', 'Lokasi tidak dapat dihapus karena masih digunakan oleh event.');

    $this->assertDatabaseHas('lokasis', [
        'id' => $lokasi->id,
    ]);
});

test('non-admin cannot create lokasi', function () {
    $user = User::factory()->create(['role' => 'user']);
    
    $response = $this
        ->actingAs($user)
        ->post('/admin/lokasis', [
            'nama'      => 'Gedung A',
            'alamat'    => 'Jl. Merdeka 12',
            'kota'      => 'Bandung',
            'provinsi'  => 'Jawa Barat',
            'kapasitas' => 1000,
        ]);

    $response->assertStatus(403);
});
