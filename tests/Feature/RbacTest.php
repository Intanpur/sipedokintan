<?php

namespace Tests\Feature;

use App\Models\Dokumentasi;
use App\Models\FolderDokumentasi;
use App\Models\Kegiatan;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\Concerns\SeedsRbac;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase, SeedsRbac;

    private string $relPath = 'phpunit_rbac/sample.txt';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedRbac();
    }

    protected function tearDown(): void
    {
        @unlink(storage_path('app/private/' . $this->relPath));
        @rmdir(storage_path('app/private/phpunit_rbac'));

        parent::tearDown();
    }

    private function fileOf(string $status = 'upload'): Dokumentasi
    {
        return $this->makeDokumentasi(
            $this->makeUser('petugas'),
            $this->makeUser('pimpinan'),
            $status,
            $this->relPath,
        );
    }

    /** Berkas kepunyaan petugas A; petugas B yang mencoba mengubah atau menghapus. */
    public function test_petugas_cannot_delete_file_uploaded_by_another_petugas(): void
    {
        $file = $this->fileOf();

        $this->actingAs($this->makeUser('petugas'))
            ->delete(route('petugas.dokumentasi.destroy', $file->id))
            ->assertForbidden();

        $this->assertDatabaseHas('dokumentasi', ['id' => $file->id]);
    }

    public function test_petugas_cannot_rename_file_uploaded_by_another_petugas(): void
    {
        $file = $this->fileOf();

        $this->actingAs($this->makeUser('petugas'))
            ->put(route('petugas.dokumentasi.update', $file->id), ['nama_file' => 'baru.jpg'])
            ->assertForbidden();

        $this->assertDatabaseHas('dokumentasi', ['id' => $file->id, 'nama_file' => 'sample.jpg']);
    }

    public function test_petugas_can_delete_own_file(): void
    {
        $owner = $this->makeUser('petugas');
        $file = $this->makeDokumentasi($owner, $this->makeUser('pimpinan'), 'upload', $this->relPath);

        $this->actingAs($owner)
            ->delete(route('petugas.dokumentasi.destroy', $file->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('dokumentasi', ['id' => $file->id]);
    }

    public function test_petugas_cannot_edit_kegiatan_created_by_another_petugas(): void
    {
        $kegiatan = Kegiatan::create([
            'nama_kegiatan' => 'Liputan Uji',
            'lokasi' => 'Kantor',
            'tanggal_kegiatan' => now()->toDateString(),
            'waktu_mulai' => '08:00',
            'created_by' => $this->makeUser('petugas')->id,
            'pimpinan_id' => $this->makeUser('pimpinan')->id,
        ]);

        $this->actingAs($this->makeUser('petugas'))
            ->put(route('petugas.kegiatan.update', $kegiatan->id), ['nama_kegiatan' => 'Diubah'])
            ->assertForbidden();

        $this->assertDatabaseHas('kegiatan', ['id' => $kegiatan->id, 'nama_kegiatan' => 'Liputan Uji']);
    }

    public function test_petugas_cannot_edit_folder_created_by_another_petugas(): void
    {
        $owner = $this->makeUser('petugas');
        $kegiatan = Kegiatan::create([
            'nama_kegiatan' => 'Liputan Uji',
            'lokasi' => 'Kantor',
            'tanggal_kegiatan' => now()->toDateString(),
            'waktu_mulai' => '08:00',
            'created_by' => $owner->id,
            'pimpinan_id' => $this->makeUser('pimpinan')->id,
        ]);
        $folder = FolderDokumentasi::create([
            'kegiatan_id' => $kegiatan->id,
            'nama_folder' => 'Folder Asli',
            'created_by' => $owner->id,
        ]);

        $this->actingAs($this->makeUser('petugas'))
            ->put(route('petugas.folder.update', $folder->id), ['nama_folder' => 'Diubah'])
            ->assertForbidden();

        $this->assertDatabaseHas('folder_dokumentasi', ['id' => $folder->id, 'nama_folder' => 'Folder Asli']);
    }

    public function test_editor_is_blocked_from_petugas_routes(): void
    {
        $this->actingAs($this->makeUser('editor'))
            ->get(route('petugas.kegiatan.index'))
            ->assertForbidden();
    }

    public function test_pimpinan_is_blocked_from_upload_route(): void
    {
        $this->actingAs($this->makeUser('pimpinan'))
            ->post(route('petugas.folder.upload', 1))
            ->assertForbidden();
    }

    public function test_admin_can_open_user_management(): void
    {
        $this->actingAs($this->makeUser('admin'))
            ->get(route('admin.datapetugas.index'))
            ->assertOk();
    }

    public function test_role_seeder_can_run_again_without_duplicates(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $this->assertSame(count(RolePermissionSeeder::ROLES), Role::count());
        $this->assertSame(count(RolePermissionSeeder::PERMISSIONS), Permission::count());
        $this->assertCount(
            count(RolePermissionSeeder::PERMISSIONS),
            Role::findByName('admin', 'web')->permissions,
        );
    }
}
