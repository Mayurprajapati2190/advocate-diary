<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminDiaryModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_platform_admin_and_all_modules(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'mayurprajapati2190@gmail.com')->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->is_admin);
        $this->assertNotNull($admin->email_verified_at);
        $this->assertNotNull($admin->current_team_id);

        $this->assertDatabaseHas('clients', ['team_id' => $admin->current_team_id, 'name' => 'Ramesh Patel']);
        $this->assertDatabaseHas('cases', ['team_id' => $admin->current_team_id, 'case_number' => 'CS/112/2024']);
        $this->assertDatabaseHas('hearings', ['team_id' => $admin->current_team_id, 'purpose' => 'Evidence']);
        $this->assertDatabaseHas('diary_entries', ['team_id' => $admin->current_team_id, 'title' => 'Prepare affidavit']);
        $this->assertDatabaseHas('fees', ['team_id' => $admin->current_team_id, 'notes' => 'Appearance']);
        $this->assertDatabaseHas('documents', ['team_id' => $admin->current_team_id, 'original_name' => 'vakalatnama-patel.txt']);
        $this->assertDatabaseHas('reminders', ['team_id' => $admin->current_team_id, 'title' => 'Patel vs Shah: Evidence']);
    }

    public function test_platform_admin_can_login_and_open_every_module(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'mayurprajapati2190@gmail.com')->firstOrFail();
        $slug = $admin->currentTeam->slug;

        $this->post(route('login.store'), [
            'email' => 'mayurprajapati2190@gmail.com',
            'password' => 'Mayur@2190',
        ])->assertRedirect();

        $this->actingAs($admin);

        $pages = [
            'dashboard' => 'Dashboard',
            'calendar' => 'diary/Calendar',
            'clients' => 'diary/Clients',
            'cases' => 'diary/Cases',
            'hearings' => 'diary/Hearings',
            'diary' => 'diary/Diary',
            'fees' => 'diary/Fees',
            'documents' => 'diary/Documents',
            'reminders' => 'diary/Reminders',
            'search' => 'diary/Search',
        ];

        foreach ($pages as $path => $component) {
            $this->get("/{$slug}/{$path}")
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page->component($component));
        }

        $caseId = $admin->currentTeam->id
            ? \App\Models\CaseFile::query()->where('team_id', $admin->current_team_id)->value('id')
            : null;

        $this->get("/{$slug}/cases/{$caseId}")
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('diary/CaseShow'));

        $documentId = \App\Models\Document::query()->where('team_id', $admin->current_team_id)->value('id');

        $this->get("/{$slug}/documents/{$documentId}/download")->assertOk();
    }

    public function test_platform_admin_can_create_a_client_from_the_web(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'mayurprajapati2190@gmail.com')->firstOrFail();

        $this->actingAs($admin)
            ->post("/{$admin->currentTeam->slug}/clients", [
                'name' => 'New Client',
                'phone' => '9000000000',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('clients', [
            'team_id' => $admin->current_team_id,
            'name' => 'New Client',
        ]);
    }

    public function test_api_login_works_for_platform_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/api/login', [
            'email' => 'mayurprajapati2190@gmail.com',
            'password' => 'Mayur@2190',
        ])
            ->assertOk()
            ->assertJsonPath('user.email', 'mayurprajapati2190@gmail.com')
            ->assertJsonPath('user.is_admin', true)
            ->assertJsonStructure(['token']);
    }
}
