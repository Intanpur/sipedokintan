<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PragmaRX\Google2FA\Google2FA;
use Tests\Concerns\SeedsRbac;
use Tests\TestCase;

class TwoFactorAndAccessTest extends TestCase
{
    use RefreshDatabase, SeedsRbac;

    private const SECRET = 'JBSWY3DPEHPK3PXP';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedRbac();

        // Login memerlukan verifikasi reCAPTCHA; di test selalu dianggap valid.
        config(['services.recaptcha.secret_key' => 'test-secret']);
        Http::fake(['https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true])]);
    }

    /** Mengaktifkan 2FA (sudah dikonfirmasi) untuk pengguna. */
    private function enableTwoFactor(User $user): User
    {
        $user->forceFill([
            'two_factor_secret'          => encrypt(self::SECRET),
            'two_factor_recovery_codes'  => encrypt(json_encode(['recovery-aaaa-bbbb'])),
            'two_factor_confirmed_at'    => now(),
        ])->save();

        return $user->fresh();
    }

    private function login(User $user)
    {
        return $this->post('/login', [
            'email'                => $user->email,
            'password'             => 'password',
            'g-recaptcha-response' => 'ok',
        ]);
    }

    public function test_admin_without_two_factor_can_still_open_admin_menu(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_admin_with_two_factor_can_open_admin_menu(): void
    {
        $admin = $this->enableTwoFactor(User::factory()->create(['role' => 'admin', 'is_active' => true]));

        $this->actingAs($admin)
            ->get('/admin/permissions')
            ->assertOk()
            ->assertSee('Matriks Permission per Peran');
    }

    public function test_login_with_two_factor_asks_for_code_before_authenticating(): void
    {
        $user = $this->enableTwoFactor(User::factory()->create(['role' => 'petugas', 'is_active' => true]));

        $this->login($user)->assertRedirect(route('two-factor.login'));
        $this->assertGuest();
    }

    public function test_wrong_two_factor_code_keeps_user_logged_out(): void
    {
        $user = $this->enableTwoFactor(User::factory()->create(['role' => 'petugas', 'is_active' => true]));

        $this->login($user);

        $this->post(route('two-factor.login.store'), ['code' => '000000'])
            ->assertSessionHasErrors('code');
        $this->assertGuest();
    }

    public function test_valid_two_factor_code_completes_login(): void
    {
        $user = $this->enableTwoFactor(User::factory()->create(['role' => 'petugas', 'is_active' => true]));

        $this->login($user);

        $code = app(Google2FA::class)->getCurrentOtp(self::SECRET);

        $this->post(route('two-factor.login.store'), ['code' => $code])
            ->assertRedirect(route('petugas.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_recovery_code_completes_login(): void
    {
        $user = $this->enableTwoFactor(User::factory()->create(['role' => 'petugas', 'is_active' => true]));

        $this->login($user);

        $this->post(route('two-factor.login.store'), ['recovery_code' => 'recovery-aaaa-bbbb'])
            ->assertRedirect(route('petugas.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_without_two_factor_logs_in_directly(): void
    {
        $user = User::factory()->create(['role' => 'petugas', 'is_active' => true]);

        $this->login($user)->assertRedirect(route('petugas.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_can_open_hak_akses_menu(): void
    {
        $admin = $this->enableTwoFactor(User::factory()->create(['role' => 'admin', 'is_active' => true]));

        $this->actingAs($admin)
            ->get('/admin/hakakses')
            ->assertOk();
    }

    public function test_admin_can_change_role_of_another_user(): void
    {
        $admin = $this->enableTwoFactor(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $petugas = User::factory()->create(['role' => 'petugas', 'is_active' => true]);

        $this->actingAs($admin)
            ->put(route('admin.hakakses.update', $petugas->id), ['role' => 'editor', 'is_active' => 1])
            ->assertRedirect(route('admin.hakakses'));

        $petugas->refresh();
        $this->assertSame('editor', $petugas->role);
        $this->assertTrue($petugas->hasRole('editor'));
    }

    public function test_admin_cannot_demote_own_account(): void
    {
        $admin = $this->enableTwoFactor(User::factory()->create(['role' => 'admin', 'is_active' => true]));

        $this->actingAs($admin)
            ->put(route('admin.hakakses.update', $admin->id), ['role' => 'petugas', 'is_active' => 1])
            ->assertSessionHasErrors('role');

        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_profile_shows_setup_qr_while_two_factor_is_pending(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $admin->forceFill(['two_factor_secret' => encrypt(self::SECRET)])->save();

        $this->actingAs($admin)
            ->get('/profile')
            ->assertOk()
            ->assertSee(self::SECRET)
            ->assertSee('Konfirmasi &amp; Aktifkan', false);
    }

    public function test_profile_shows_status_when_two_factor_is_active(): void
    {
        $admin = $this->enableTwoFactor(User::factory()->create(['role' => 'admin', 'is_active' => true]));

        $this->actingAs($admin)
            ->get('/profile')
            ->assertOk()
            ->assertSee('2FA aktif sejak')
            ->assertSee('Nonaktifkan 2FA')
            ->assertDontSee(self::SECRET);
    }

    public function test_profile_offers_activation_when_two_factor_is_off(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas', 'is_active' => true]);

        $this->actingAs($petugas)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Aktifkan 2FA');
    }

    public function test_user_can_set_up_two_factor_from_profile(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas', 'is_active' => true]);

        // Mengaktifkan dan mengubah 2FA meminta konfirmasi password (dalam 3 jam terakhir).
        $this->actingAs($petugas)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->post(route('two-factor.enable'))
            ->assertRedirect();

        $petugas->refresh();
        $this->assertNotNull($petugas->two_factor_secret);
        $this->assertNull($petugas->two_factor_confirmed_at);

        $secret = decrypt($petugas->two_factor_secret);
        $code = app(Google2FA::class)->getCurrentOtp($secret);

        $this->actingAs($petugas)
            ->withSession(['auth.password_confirmed_at' => time()])
            ->post(route('two-factor.confirm'), ['code' => $code])
            ->assertRedirect();

        $this->assertNotNull($petugas->fresh()->two_factor_confirmed_at);
    }

    public function test_petugas_cannot_open_hak_akses_menu(): void
    {
        $petugas = User::factory()->create(['role' => 'petugas', 'is_active' => true]);

        $this->actingAs($petugas)
            ->get('/admin/hakakses')
            ->assertForbidden();
    }
}
