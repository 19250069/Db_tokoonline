<?php

namespace Tests\Feature;

use App\Models\FotoProduk;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class TokoOnlineFeatureTest extends TestCase
{
    use DatabaseTransactions;

    private string $tmpDir;
    private array $createdPublicFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->tmpDir = storage_path('app/.tmp_test');
        if (!is_dir($this->tmpDir)) {
            mkdir($this->tmpDir, 0777, true);
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->createdPublicFiles as $file) {
            if (file_exists($file)) {
                @unlink($file);
            }
        }
        if (is_dir($this->tmpDir)) {
            foreach (glob($this->tmpDir . '/*') as $f) {
                @unlink($f);
            }
            @rmdir($this->tmpDir);
        }
        parent::tearDown();
    }

    private function makeWorkspaceUploadedImage(string $name = 'sample.png'): UploadedFile
    {
        $src = public_path('image/icon_univ_bsi.png');
        $dst = $this->tmpDir . DIRECTORY_SEPARATOR . uniqid() . '_' . $name;
        copy($src, $dst);

        return new UploadedFile($dst, $name, 'image/png', null, true);
    }

    /**
     * Minggu 5: Black Box Authentication (6 skenario).
     */
    public function test_authentication_black_box_scenarios(): void
    {
        // 1. Guest diarahkan ke backend.login
        $this->get(route('backend.beranda'))
            ->assertRedirect(route('backend.login'));

        // 2. Email & password kosong
        $this->post(route('backend.login'), [
            'email' => '',
            'password' => '',
        ])->assertSessionHasErrors(['email', 'password']);

        // 3. Format email salah
        $this->post(route('backend.login'), [
            'email' => 'bukan-email',
            'password' => 'P@55word',
        ])->assertSessionHasErrors(['email']);

        // 4. Email / password salah
        $this->post(route('backend.login'), [
            'email' => 'admin@gmail.com',
            'password' => 'salah123',
        ])->assertSessionHas('error', 'Login Gagal');

        // 5. User status NonAktif (0) ditolak
        User::create([
            'nama' => 'User NonAktif',
            'email' => 'nonaktif@gmail.com',
            'role' => '0',
            'status' => 0,
            'hp' => '081234567899',
            'password' => bcrypt('P@55word'),
        ]);
        $this->post(route('backend.login'), [
            'email' => 'nonaktif@gmail.com',
            'password' => 'P@55word',
        ])->assertSessionHas('error', 'User belum aktif');

        // 6. Login sukses (status 1) & logout
        $this->post(route('backend.login'), [
            'email' => 'admin@gmail.com',
            'password' => 'P@55word',
        ])->assertRedirect(route('backend.beranda'));

        $this->get(route('backend.beranda'))
            ->assertStatus(200)
            ->assertSee('Selamat Datang, Administrator');

        $this->post(route('backend.logout'))
            ->assertRedirect(route('backend.login'));
    }

    /**
     * Minggu 9 & 10.1: CRUD Kategori + Validasi Bahasa Indonesia.
     */
    public function test_kategori_crud_and_indonesian_validation(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->actingAs($admin);

        // Index menampilkan seeder kategori
        $this->get(route('backend.kategori.index'))
            ->assertStatus(200)
            ->assertSee('Brownies')
            ->assertSee('Wingko');

        // Create & Store
        $this->get(route('backend.kategori.create'))->assertStatus(200);
        $this->post(route('backend.kategori.store'), [
            'nama_kategori' => 'Kue Lapis Test',
        ])->assertRedirect(route('backend.kategori.index'))
            ->assertSessionHas('success', 'Data berhasil tersimpan');

        // Validasi unique Bahasa Indonesia
        $response = $this->post(route('backend.kategori.store'), [
            'nama_kategori' => 'Brownies',
        ]);
        $response->assertSessionHasErrors([
            'nama_kategori' => 'Isian nama kategori sudah ada sebelumnya.',
        ]);

        // Edit & Update
        $kat = Kategori::where('nama_kategori', 'Kue Lapis Test')->firstOrFail();
        $this->get(route('backend.kategori.edit', $kat->id))->assertStatus(200);
        $this->put(route('backend.kategori.update', $kat->id), [
            'nama_kategori' => 'Kue Lapis Update',
        ])->assertRedirect(route('backend.kategori.index'))
            ->assertSessionHas('success', 'Data berhasil diperbaharui');

        $this->assertDatabaseHas('kategori', ['id' => $kat->id, 'nama_kategori' => 'Kue Lapis Update']);

        // Destroy
        $this->delete(route('backend.kategori.destroy', $kat->id))
            ->assertRedirect(route('backend.kategori.index'))
            ->assertSessionHas('success', 'Data berhasil dihapus');

        $this->assertDatabaseMissing('kategori', ['id' => $kat->id]);
    }

    /**
     * Minggu 7: CRUD User + Password Kombinasi + ImageHelper Resize 385x400 + Hapus Foto Fisik.
     */
    public function test_user_crud_with_photo_resize_and_cleanup(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $this->actingAs($admin);

        $this->get(route('backend.user.index'))
            ->assertStatus(200)
            ->assertSee('zero_config');

        // Password tidak memenuhi kombinasi ditolak
        $this->post(route('backend.user.store'), [
            'nama' => 'Budi Lemah',
            'email' => 'budilemah@gmail.com',
            'role' => '0',
            'hp' => '081234567890',
            'password' => 'lemah123',
            'password_confirmation' => 'lemah123',
        ])->assertSessionHasErrors(['password']);

        // Store dengan foto & password kombinasi
        $this->post(route('backend.user.store'), [
            'nama' => 'Budi Kuat',
            'email' => 'budikuat@gmail.com',
            'role' => '0',
            'hp' => '081234567890',
            'password' => 'P@55word',
            'password_confirmation' => 'P@55word',
            'foto' => $this->makeWorkspaceUploadedImage('user1.png'),
        ])->assertRedirect(route('backend.user.index'))
            ->assertSessionHas('success', 'Data berhasil tersimpan');

        $created = User::where('email', 'budikuat@gmail.com')->firstOrFail();
        $this->assertNotNull($created->foto);
        $firstPhoto = public_path('storage/img-user/' . $created->foto);
        $this->createdPublicFiles[] = $firstPhoto;
        $this->assertFileExists($firstPhoto);
        $size = getimagesize($firstPhoto);
        $this->assertEquals(385, $size[0]);
        $this->assertEquals(400, $size[1]);

        // Update dengan foto baru -> foto lama terhapus
        $this->put(route('backend.user.update', $created->id), [
            'nama' => 'Budi Updated',
            'email' => 'budikuat@gmail.com',
            'role' => '1',
            'status' => '1',
            'hp' => '081234567891',
            'foto' => $this->makeWorkspaceUploadedImage('user2.png'),
        ])->assertRedirect(route('backend.user.index'))
            ->assertSessionHas('success', 'Data berhasil diperbaharui');

        $created->refresh();
        $secondPhoto = public_path('storage/img-user/' . $created->foto);
        $this->createdPublicFiles[] = $secondPhoto;
        $this->assertFileDoesNotExist($firstPhoto);
        $this->assertFileExists($secondPhoto);

        // Destroy -> foto fisik terhapus
        $this->delete(route('backend.user.destroy', $created->id))
            ->assertRedirect(route('backend.user.index'))
            ->assertSessionHas('success', 'Data berhasil dihapus');

        $this->assertFileDoesNotExist($secondPhoto);
        $this->assertDatabaseMissing('user', ['id' => $created->id]);
    }

    /**
     * Minggu 10 & 11: CRUD Produk, 4 Thumbnail, Foto Tambahan (+ Gambar), Edit & Destroy Cleanup.
     */
    public function test_produk_and_foto_produk_full_lifecycle(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $kategori = Kategori::where('nama_kategori', 'Combro')->firstOrFail();
        $this->actingAs($admin);

        // Create view memuat previewFoto & ckeditor
        $this->get(route('backend.produk.create'))
            ->assertStatus(200)
            ->assertSee('previewFoto()', false)
            ->assertSee('id="ckeditor"', false);

        // Store produk -> menghasilkan 4 file fisik
        $this->post(route('backend.produk.store'), [
            'kategori_id' => $kategori->id,
            'nama_produk' => 'Combro Spesial Test',
            'detail' => '<p>Detail produk combro spesial.</p>',
            'harga' => 28000,
            'berat' => 580,
            'stok' => 15,
            'foto' => $this->makeWorkspaceUploadedImage('produk1.png'),
        ])->assertRedirect(route('backend.produk.index'))
            ->assertSessionHas('success', 'Data berhasil tersimpan');

        $produk = Produk::where('nama_produk', 'Combro Spesial Test')->firstOrFail();
        $this->assertEquals($admin->id, $produk->user_id);
        $this->assertEquals(0, $produk->status);

        $dir = public_path('storage/img-produk/');
        $firstSet = [
            $dir . $produk->foto,
            $dir . 'thumb_lg_' . $produk->foto,
            $dir . 'thumb_md_' . $produk->foto,
            $dir . 'thumb_sm_' . $produk->foto,
        ];
        foreach ($firstSet as $f) {
            $this->createdPublicFiles[] = $f;
            $this->assertFileExists($f);
        }

        // Index menampilkan produk + tombol Gambar
        $this->get(route('backend.produk.index'))
            ->assertStatus(200)
            ->assertSee('Combro Spesial Test')
            ->assertSee('Rp. 28.000')
            ->assertSee('Gambar');

        // Show & tambah foto tambahan (Minggu 11.4)
        $this->get(route('backend.produk.show', $produk->id))
            ->assertStatus(200)
            ->assertSee('Detail Produk');

        $this->post(route('backend.foto_produk.store'), [
            'produk_id' => $produk->id,
            'foto_produk' => [$this->makeWorkspaceUploadedImage('tambahan1.png')],
        ])->assertRedirect(route('backend.produk.show', $produk->id))
            ->assertSessionHas('success', 'Foto berhasil ditambahkan.');

        $fotoTambahan = FotoProduk::where('produk_id', $produk->id)->firstOrFail();
        $extraFile1 = $dir . $fotoTambahan->foto;
        $this->createdPublicFiles[] = $extraFile1;
        $this->assertFileExists($extraFile1);

        // Hapus foto tambahan via destroyFoto
        $this->delete(route('backend.foto_produk.destroy', $fotoTambahan->id))
            ->assertRedirect(route('backend.produk.show', $produk->id))
            ->assertSessionHas('success', 'Foto berhasil dihapus.');
        $this->assertFileDoesNotExist($extraFile1);

        // Tambah satu foto tambahan lagi untuk uji hapus cascade saat destroy produk
        $this->post(route('backend.foto_produk.store'), [
            'produk_id' => $produk->id,
            'foto_produk' => [$this->makeWorkspaceUploadedImage('tambahan2.png')],
        ]);
        $fotoTambahan2 = FotoProduk::where('produk_id', $produk->id)->firstOrFail();
        $extraFile2 = $dir . $fotoTambahan2->foto;
        $this->createdPublicFiles[] = $extraFile2;
        $this->assertFileExists($extraFile2);

        // Edit & Update produk dengan foto baru (Minggu 11.5)
        $this->get(route('backend.produk.edit', $produk->id))
            ->assertStatus(200)
            ->assertSee('Combro Spesial Test');

        $this->put(route('backend.produk.update', $produk->id), [
            'kategori_id' => $kategori->id,
            'status' => '1',
            'nama_produk' => 'Combro Spesial Update',
            'detail' => '<p>Detail terupdate.</p>',
            'harga' => 32000,
            'berat' => 600,
            'stok' => 20,
            'foto' => $this->makeWorkspaceUploadedImage('produk2.png'),
        ])->assertRedirect(route('backend.produk.index'))
            ->assertSessionHas('success', 'Data berhasil diperbaharui');

        $produk->refresh();
        foreach ($firstSet as $f) {
            $this->assertFileDoesNotExist($f);
        }
        $secondSet = [
            $dir . $produk->foto,
            $dir . 'thumb_lg_' . $produk->foto,
            $dir . 'thumb_md_' . $produk->foto,
            $dir . 'thumb_sm_' . $produk->foto,
        ];
        foreach ($secondSet as $f) {
            $this->createdPublicFiles[] = $f;
            $this->assertFileExists($f);
        }

        // Destroy produk -> 4 foto utama & foto tambahan ikut terhapus
        $this->delete(route('backend.produk.destroy', $produk->id))
            ->assertRedirect(route('backend.produk.index'))
            ->assertSessionHas('success', 'Data berhasil dihapus');

        foreach ($secondSet as $f) {
            $this->assertFileDoesNotExist($f);
        }
        $this->assertFileDoesNotExist($extraFile2);
        $this->assertDatabaseMissing('produk', ['id' => $produk->id]);
        $this->assertDatabaseMissing('foto_produk', ['id' => $fotoTambahan2->id]);
    }

    /**
     * Minggu 12: Laporan Data User & Laporan Data Produk.
     */
    public function test_laporan_user_and_produk(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $kategori = Kategori::firstOrFail();
        $this->actingAs($admin);

        // Form laporan tampil
        $this->get(route('backend.laporan.formuser'))
            ->assertStatus(200)
            ->assertSee('Laporan Data User');
        $this->get(route('backend.laporan.formproduk'))
            ->assertStatus(200)
            ->assertSee('Laporan Data Produk');

        // Validasi tanggal_akhir < tanggal_awal
        $this->post(route('backend.laporan.cetakuser'), [
            'tanggal_awal' => '2026-12-11',
            'tanggal_akhir' => '2026-12-01',
        ])->assertSessionHasErrors([
            'tanggal_akhir' => 'Tanggal Akhir harus lebih besar atau sama dengan Tanggal Awal.',
        ]);

        // Cetak laporan user untuk tanggal hari ini
        $today = date('Y-m-d');
        $this->post(route('backend.laporan.cetakuser'), [
            'tanggal_awal' => $today,
            'tanggal_akhir' => $today,
        ])->assertStatus(200)
            ->assertSee('Laporan User')
            ->assertSee('admin@gmail.com')
            ->assertSee('window.print()');

        // Buat 1 produk dan cetak laporan produk untuk tanggal hari ini
        Produk::create([
            'kategori_id' => $kategori->id,
            'user_id' => $admin->id,
            'status' => 1,
            'nama_produk' => 'Produk Laporan Test',
            'detail' => 'Detail laporan',
            'harga' => 45000,
            'stok' => 10,
            'berat' => 500,
            'foto' => 'img-default.jpg',
        ]);

        $this->post(route('backend.laporan.cetakproduk'), [
            'tanggal_awal' => $today,
            'tanggal_akhir' => $today,
        ])->assertStatus(200)
            ->assertSee('Laporan Produk')
            ->assertSee('Produk Laporan Test')
            ->assertSee('Rp. 45.000')
            ->assertSee('window.print()');
    }
}
