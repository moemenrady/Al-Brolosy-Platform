<?php

namespace Tests\Feature;

use App\Models\PlatformSetting;
use App\Models\TopAchieverEmployee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopAchieversTest extends TestCase
{
    use RefreshDatabase;

    public function test_voting_page_is_accessible_and_groups_employees_by_department(): void
    {
        TopAchieverEmployee::create([
            'name' => 'Ahmed Sales Star',
            'department' => 'Sales',
            'job_title' => 'Senior Property Consultant',
            'branch' => 'Head Office',
        ]);

        TopAchieverEmployee::create([
            'name' => 'Sara Marketing Star',
            'department' => 'Marketing',
            'job_title' => 'Creative Director',
            'branch' => 'Head Office',
        ]);

        $response = $this->get(route('top-achievers.index'));

        $response->assertOk();
        $response->assertSee('Ahmed Sales Star');
        $response->assertSee('Sara Marketing Star');
        $response->assertSee('Sales');
        $response->assertSee('Marketing');
    }

    public function test_device_can_vote_once_per_department_and_not_twice_in_same_department(): void
    {
        $sales1 = TopAchieverEmployee::create([
            'name' => 'Sales Emp 1',
            'department' => 'Sales',
        ]);
        $sales2 = TopAchieverEmployee::create([
            'name' => 'Sales Emp 2',
            'department' => 'Sales',
        ]);
        $mkt1 = TopAchieverEmployee::create([
            'name' => 'Marketing Emp 1',
            'department' => 'Marketing',
        ]);

        // First vote in Sales succeeds
        $res1 = $this->postJson(route('top-achievers.vote'), [
            'employee_id' => $sales1->id,
            'device_token' => 'device-abc-123',
            'device_fingerprint' => 'fp-abc-123',
        ]);
        $res1->assertOk()->assertJson(['success' => true, 'votes_count' => 1]);

        // Second vote in Sales from same device is blocked
        $res2 = $this->postJson(route('top-achievers.vote'), [
            'employee_id' => $sales2->id,
            'device_token' => 'device-abc-123',
            'device_fingerprint' => 'fp-abc-123',
        ]);
        $res2->assertStatus(409)->assertJson(['already_voted' => true]);

        // Voting in a different department (Marketing) succeeds
        $res3 = $this->postJson(route('top-achievers.vote'), [
            'employee_id' => $mkt1->id,
            'device_token' => 'device-abc-123',
            'device_fingerprint' => 'fp-abc-123',
        ]);
        $res3->assertOk()->assertJson(['success' => true, 'votes_count' => 1]);
    }

    public function test_admin_can_toggle_voting_and_update_employee_rank(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $emp = TopAchieverEmployee::create([
            'name' => 'Top Performer',
            'department' => 'Operations',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.top-achievers.update', $emp), [
                'name' => 'Top Performer',
                'department' => 'Operations',
                'manual_rank' => 1,
                'is_active' => 1,
            ])
            ->assertRedirect();

        $this->assertEquals(1, $emp->fresh()->manual_rank);

        $this->actingAs($admin)
            ->post(route('admin.top-achievers.toggle-voting'))
            ->assertRedirect();

        $this->assertEquals('0', PlatformSetting::get('top_achievers_voting_active', '1'));
    }
}
