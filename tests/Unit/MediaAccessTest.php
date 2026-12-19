<?php

namespace Tests\Unit;

use App\Models\Dokumentasi;
use App\Support\MediaAccess;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\Concerns\SeedsRbac;
use Tests\TestCase;

class MediaAccessTest extends TestCase
{
    use RefreshDatabase, SeedsRbac;

    private string $dir = 'phpunit_media';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedRbac();

        $absDir = storage_path('app/private/' . $this->dir);
        if (!is_dir($absDir)) {
            mkdir($absDir, 0755, true);
        }
        file_put_contents($absDir . '/sample.txt', 'x');
    }

    protected function tearDown(): void
    {
        @unlink(storage_path('app/private/' . $this->dir . '/sample.txt'));
        @rmdir(storage_path('app/private/' . $this->dir));

        parent::tearDown();
    }

    #[Test]
    public function it_resolves_a_file_inside_the_storage_roots(): void
    {
        $this->assertNotNull(MediaAccess::physicalPath($this->dir . '/sample.txt'));
        $this->assertNotNull(MediaAccess::physicalPath('storage/' . $this->dir . '/sample.txt'));
    }

    #[Test]
    public function it_blocks_path_traversal_and_absolute_paths(): void
    {
        $this->assertNull(MediaAccess::physicalPath('../../.env'));
        $this->assertNull(MediaAccess::physicalPath('public/../../.env'));
        $this->assertNull(MediaAccess::physicalPath('/etc/passwd'));
        $this->assertNull(MediaAccess::physicalPath($this->dir . "/sample.txt\0.php"));
        $this->assertNull(MediaAccess::physicalPath(null));
        $this->assertNull(MediaAccess::physicalPath(''));
    }

    #[Test]
    public function editor_only_sees_selected_files(): void
    {
        $editor = $this->makeUser('editor');

        $this->assertFalse(MediaAccess::canView($editor, new Dokumentasi(['status' => 'upload'])));
        $this->assertFalse(MediaAccess::canView($editor, new Dokumentasi(['status' => 'revisi'])));
        $this->assertTrue(MediaAccess::canView($editor, new Dokumentasi(['status' => 'dipilih'])));
        $this->assertTrue(MediaAccess::canView($editor, new Dokumentasi(['status' => 'editing'])));
        $this->assertTrue(MediaAccess::canView($editor, new Dokumentasi(['status' => 'selesai'])));
    }

    #[Test]
    public function admin_and_petugas_can_view_any_file(): void
    {
        $upload = new Dokumentasi(['status' => 'upload']);

        $this->assertTrue(MediaAccess::canView($this->makeUser('admin'), $upload));
        $this->assertTrue(MediaAccess::canView($this->makeUser('petugas'), $upload));
    }
}
