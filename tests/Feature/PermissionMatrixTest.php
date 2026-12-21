<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\Concerns\SeedsRbac;
use Tests\TestCase;

class PermissionMatrixTest extends TestCase
{
    use RefreshDatabase, SeedsRbac;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedRbac();
    }

    public function test_admin_can_change_permissions_of_a_role(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->put(route('admin.permissions.update'), [
                'perms' => ['petugas' => ['kegiatan.view', 'folder.view']],
            ])
            ->assertRedirect(route('admin.permissions.index'));

        $petugas = Role::findByName('petugas', 'web');
        $this->assertEqualsCanonicalizing(
            ['kegiatan.view', 'folder.view'],
            $petugas->permissions->pluck('name')->all()
        );
    }

    public function test_admin_role_always_keeps_every_permission(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->put(route('admin.permissions.update'), ['perms' => ['admin' => []]])
            ->assertRedirect();

        $this->assertSame(
            Permission::count(),
            Role::findByName('admin', 'web')->permissions()->count()
        );
    }

    public function test_unknown_permission_names_are_ignored(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->put(route('admin.permissions.update'), [
                'perms' => ['editor' => ['editing.view', 'izin.palsu']],
            ])
            ->assertRedirect();

        $this->assertEqualsCanonicalizing(
            ['editing.view'],
            Role::findByName('editor', 'web')->permissions->pluck('name')->all()
        );
    }

    public function test_changed_permission_applies_to_users_immediately(): void
    {
        $petugas = $this->makeUser('petugas');
        $this->assertTrue($petugas->hasPermissionTo('kegiatan.create'));

        $this->actingAs($this->makeUser('admin'))
            ->put(route('admin.permissions.update'), [
                'perms' => ['petugas' => ['kegiatan.view']],
            ]);

        $this->assertFalse($petugas->fresh()->hasPermissionTo('kegiatan.create'));
    }

    public function test_petugas_cannot_change_permissions(): void
    {
        $this->actingAs($this->makeUser('petugas'))
            ->put(route('admin.permissions.update'), ['perms' => ['petugas' => []]])
            ->assertForbidden();
    }

    public function test_admin_sees_profile_link_in_navbar(): void
    {
        $this->actingAs($this->makeUser('admin'))
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Profil Saya &amp; 2FA', false);
    }
}
