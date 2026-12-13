<?php

namespace Tests\Feature;

use App\Http\Controllers\UmrahRaffleController;
use App\Models\UmrahRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UmrahRaffleTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $salesUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@umrah.test',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->salesUser = User::create([
            'name' => 'Sales User',
            'email' => 'sales@umrah.test',
            'password' => bcrypt('password'),
            'role' => 'sales',
        ]);
    }

    public function test_public_umrah_raffle_page_is_accessible(): void
    {
        $response = $this->get(route('umrah.index'));

        $response->assertStatus(200);
        $response->assertSee('قرعة الفوز بـ');
        $response->assertSee('عمرة رمضان المبارك');
        $response->assertSee('albrolosy_logo.png');
    }

    public function test_user_can_register_and_receives_device_cookie(): void
    {
        $response = $this->postJson(route('umrah.store'), [
            'full_name' => 'أحمد محمد علي البرلسي',
            'phone' => '٠١٠١٢٣٤٥٦٧٨', // Arabic digits normalized automatically
            'national_id' => '٢٩٠٠١٠١١٢٣٤٥٦٧',
            'governorate' => 'كفر الشيخ',
            'city' => 'بلطيم',
            'age' => 36,
            'gender' => 'male',
            'has_valid_passport' => true,
            'notes' => 'دعوة صالحة',
            'agree_terms' => '1',
            'device_token' => 'device-token-abc-123',
            'device_fingerprint' => 'fp-hash-xyz-123',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'device_token' => 'device-token-abc-123',
            ])
            ->assertCookie(UmrahRaffleController::COOKIE_NAME, 'device-token-abc-123');

        $this->assertDatabaseHas('umrah_registrations', [
            'full_name' => 'أحمد محمد علي البرلسي',
            'phone' => '01012345678',
            'national_id' => '29001011234567',
            'governorate' => 'كفر الشيخ',
            'device_token' => 'device-token-abc-123',
            'device_fingerprint' => 'fp-hash-xyz-123',
            'status' => 'qualified',
        ]);
    }

    public function test_same_device_cannot_register_more_than_once(): void
    {
        UmrahRegistration::create([
            'registration_code' => 'UMR-FIRST1',
            'full_name' => 'محمود حسن إبراهيم',
            'phone' => '01099887766',
            'national_id' => '28505051234567',
            'governorate' => 'القاهرة',
            'age' => 41,
            'gender' => 'male',
            'has_valid_passport' => true,
            'device_token' => 'locked-device-token',
            'device_fingerprint' => 'locked-fingerprint',
            'status' => 'qualified',
        ]);

        // Attempt 1: same device_token with different phone & national_id
        $res1 = $this->postJson(route('umrah.store'), [
            'full_name' => 'شخص آخر من نفس الجهاز',
            'phone' => '01111222333',
            'national_id' => '29202021234567',
            'governorate' => 'الجيزة',
            'age' => 30,
            'gender' => 'male',
            'has_valid_passport' => false,
            'agree_terms' => '1',
            'device_token' => 'locked-device-token',
            'device_fingerprint' => 'different-fp',
        ]);

        $res1->assertStatus(422)->assertJson(['success' => false]);

        // Attempt 2: cleared localStorage (new device_token), but same fingerprint
        $res2 = $this->postJson(route('umrah.store'), [
            'full_name' => 'شخص آخر مسح الكوكيز',
            'phone' => '01222333444',
            'national_id' => '29303031234567',
            'governorate' => 'الإسكندرية',
            'age' => 29,
            'gender' => 'female',
            'has_valid_passport' => true,
            'agree_terms' => '1',
            'device_token' => 'brand-new-token',
            'device_fingerprint' => 'locked-fingerprint',
        ]);

        $res2->assertStatus(422)->assertJson(['success' => false]);
        $this->assertEquals(1, UmrahRegistration::count());
    }

    public function test_admin_can_manage_raffle_draw_winner_and_export(): void
    {
        $reg = UmrahRegistration::create([
            'registration_code' => 'UMR-WIN001',
            'full_name' => 'فاطمة الزهراء محمد',
            'phone' => '01555666777',
            'national_id' => '28808081234567',
            'governorate' => 'الدقهلية',
            'age' => 38,
            'gender' => 'female',
            'has_valid_passport' => true,
            'device_token' => 'token-win-1',
            'status' => 'qualified',
        ]);

        // Unauthorized user cannot access admin umrah
        $this->actingAs($this->salesUser)
            ->get(route('admin.umrah.index'))
            ->assertStatus(403);

        // Admin views dashboard
        $this->actingAs($this->admin)
            ->get(route('admin.umrah.index'))
            ->assertStatus(200)
            ->assertSee('UMR-WIN001')
            ->assertSee('فاطمة الزهراء محمد');

        // Admin draws a winner
        $this->actingAs($this->admin)
            ->post(route('admin.umrah.draw-winner'))
            ->assertRedirect(route('admin.umrah.index'));

        $this->assertDatabaseHas('umrah_registrations', [
            'id' => $reg->id,
            'is_winner' => true,
            'status' => 'winner',
        ]);

        // Admin toggles registration closed
        $this->actingAs($this->admin)
            ->post(route('admin.umrah.toggle-active'))
            ->assertRedirect(route('admin.umrah.index'));

        // Public registration blocked when closed
        $this->postJson(route('umrah.store'), [
            'full_name' => 'سعيد محمود',
            'phone' => '01000000001',
            'national_id' => '29000000000001',
            'governorate' => 'القاهرة',
            'age' => 40,
            'gender' => 'male',
            'has_valid_passport' => true,
            'agree_terms' => '1',
            'device_token' => 'new-dev-token',
        ])->assertStatus(403);

        // Admin exports CSV
        $exportRes = $this->actingAs($this->admin)->get(route('admin.umrah.export'));
        $exportRes->assertStatus(200);
        $this->assertStringContainsString('text/csv', $exportRes->headers->get('Content-Type'));
    }
}
