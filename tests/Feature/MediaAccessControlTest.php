<?php

namespace Tests\Feature;

use App\Models\DisposisiPimpinan;
use App\Models\Dokumentasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsRbac;
use Tests\TestCase;

class MediaAccessControlTest extends TestCase
{
    use RefreshDatabase, SeedsRbac;

    private string $relPath = 'phpunit_feature/sample.txt';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedRbac();

        $dir = storage_path('app/private/phpunit_feature');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents(storage_path('app/private/' . $this->relPath), 'x');
    }

    protected function tearDown(): void
    {
        @unlink(storage_path('app/private/' . $this->relPath));
        @rmdir(storage_path('app/private/phpunit_feature'));

        parent::tearDown();
    }

    private function makeFile(string $status): Dokumentasi
    {
        return $this->makeDokumentasi(
            $this->makeUser('petugas'),
            $this->makeUser('pimpinan'),
            $status,
            $this->relPath,
        );
    }

    public function test_guest_is_redirected_to_login_for_media(): void
    {
        $file = $this->makeFile('dipilih');

        $this->get(route('media.file', $file->id))->assertRedirect(route('login'));
    }

    public function test_editor_cannot_open_unselected_file(): void
    {
        $file = $this->makeFile('upload');

        $this->actingAs($this->makeUser('editor'))
            ->get(route('media.file', $file->id))
            ->assertNotFound();
    }

    public function test_editor_can_open_selected_file(): void
    {
        $file = $this->makeFile('dipilih');

        $this->actingAs($this->makeUser('editor'))
            ->get(route('media.file', $file->id))
            ->assertOk();
    }

    public function test_expired_kurasi_token_is_gone(): void
    {
        $file = $this->makeFile('upload');
        $disposisi = DisposisiPimpinan::create([
            'folder_id' => $file->folder_id,
            'pimpinan_id' => $file->folder->kegiatan->pimpinan_id,
            'token' => 'expired-token-123',
            'token_expires_at' => now()->subDay(),
            'status_review' => 'pending',
        ]);

        $this->get(route('pimpinan.kurasi.wa', $disposisi->token))->assertStatus(410);
        $this->get(route('pimpinan.kurasi.wa.file', [$disposisi->token, $file->id]))->assertStatus(410);
    }

    public function test_valid_kurasi_token_serves_its_folder_file_only(): void
    {
        $file = $this->makeFile('upload');
        $disposisi = DisposisiPimpinan::create([
            'folder_id' => $file->folder_id,
            'pimpinan_id' => $file->folder->kegiatan->pimpinan_id,
            'token' => 'valid-token-123',
            'token_expires_at' => now()->addDays(3),
            'status_review' => 'pending',
        ]);

        $this->get(route('pimpinan.kurasi.wa.file', [$disposisi->token, $file->id]))->assertOk();
        $this->get(route('pimpinan.kurasi.wa.file', [$disposisi->token, 999999]))->assertNotFound();
    }
}
