<?php

namespace Tests\Feature\Api;

use App\Models\CaseFile;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DiaryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_a_token(): void
    {
        $user = User::factory()->create([
            'email' => 'advocate@diary.local',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'advocate@diary.local',
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('user.email', $user->email)
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);
    }

    public function test_authenticated_user_can_create_client_case_and_hearing(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $client = $this->postJson('/api/clients', [
            'name' => 'Ramesh Patel',
            'phone' => '9876543210',
        ])->assertCreated()->json();

        $case = $this->postJson('/api/cases', [
            'client_id' => $client['id'],
            'case_number' => 'CS/1/2026',
            'title' => 'Patel vs Shah',
            'court' => 'City Civil Court',
            'status' => 'open',
        ])->assertCreated()->json();

        $this->postJson('/api/hearings', [
            'case_id' => $case['id'],
            'hearing_date' => now()->toDateString(),
            'purpose' => 'Evidence',
            'next_date' => now()->addWeek()->toDateString(),
        ])->assertCreated();

        $this->assertDatabaseHas('reminders', [
            'case_id' => $case['id'],
            'title' => 'Patel vs Shah: Evidence',
        ]);

        $this->getJson('/api/dashboard')
            ->assertOk()
            ->assertJsonPath('open_cases', 1)
            ->assertJsonPath('clients', 1);

        $this->assertDatabaseHas('cases', [
            'id' => $case['id'],
            'team_id' => $user->current_team_id,
        ]);
    }

    public function test_guest_cannot_read_cases(): void
    {
        $this->getJson('/api/cases')->assertUnauthorized();
    }

    public function test_user_cannot_see_another_teams_case(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $client = Client::query()->create([
            'team_id' => $owner->current_team_id,
            'name' => 'Owner Client',
        ]);

        $case = CaseFile::query()->create([
            'team_id' => $owner->current_team_id,
            'client_id' => $client->id,
            'case_number' => 'CS/9/2026',
            'title' => 'Private case',
            'status' => 'open',
        ]);

        Sanctum::actingAs($other);

        $this->getJson('/api/cases/'.$case->id)->assertNotFound();
    }
}
