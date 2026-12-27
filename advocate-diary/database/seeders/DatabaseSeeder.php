<?php

namespace Database\Seeders;

use App\Enums\TeamRole;
use App\Models\CaseFile;
use App\Models\Client;
use App\Models\DiaryEntry;
use App\Models\Document;
use App\Models\Fee;
use App\Models\Hearing;
use App\Models\Reminder;
use App\Models\Team;
use App\Models\User;
use App\Support\HearingReminderSync;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->platformAdmin();
        $teamId = $admin->current_team_id;

        $patel = Client::query()->firstOrCreate(
            ['team_id' => $teamId, 'name' => 'Ramesh Patel'],
            [
                'phone' => '9876543210',
                'address' => 'Ahmedabad',
                'notes' => 'Civil matter',
            ],
        );

        $desai = Client::query()->firstOrCreate(
            ['team_id' => $teamId, 'name' => 'Meena Desai'],
            [
                'phone' => '9898989898',
                'address' => 'Surat',
                'notes' => 'Family matter',
            ],
        );

        $civil = CaseFile::query()->firstOrCreate(
            ['team_id' => $teamId, 'case_number' => 'CS/112/2024'],
            [
                'client_id' => $patel->id,
                'title' => 'Patel vs Shah',
                'court' => 'City Civil Court',
                'case_type' => 'Civil',
                'filing_date' => now()->subMonths(8)->toDateString(),
                'status' => 'open',
                'stage' => 'Evidence',
                'opposite_party' => 'Kiran Shah',
                'next_date' => now()->toDateString(),
                'notes' => 'Evidence affidavit pending.',
            ],
        );

        $family = CaseFile::query()->firstOrCreate(
            ['team_id' => $teamId, 'case_number' => 'FC/48/2025'],
            [
                'client_id' => $desai->id,
                'title' => 'Desai vs Desai',
                'court' => 'Family Court',
                'case_type' => 'Family',
                'filing_date' => now()->subMonths(3)->toDateString(),
                'status' => 'open',
                'stage' => 'Mediation',
                'opposite_party' => 'Amit Desai',
                'next_date' => now()->addDays(7)->toDateString(),
                'notes' => 'Mediation listed next week.',
            ],
        );

        $civilHearing = Hearing::query()->firstOrCreate(
            [
                'team_id' => $teamId,
                'case_id' => $civil->id,
                'hearing_date' => now()->toDateString(),
                'purpose' => 'Evidence',
            ],
            [
                'court' => 'City Civil Court',
                'next_date' => now()->addDays(14)->toDateString(),
            ],
        );

        $familyHearing = Hearing::query()->firstOrCreate(
            [
                'team_id' => $teamId,
                'case_id' => $family->id,
                'hearing_date' => now()->addDays(7)->toDateString(),
                'purpose' => 'Mediation',
            ],
            [
                'court' => 'Family Court',
                'next_date' => now()->addDays(21)->toDateString(),
            ],
        );

        $sync = app(HearingReminderSync::class);
        $sync->syncHearing($civilHearing->fresh('case'));
        $sync->syncHearing($familyHearing->fresh('case'));
        $sync->syncCaseNextDate($civil->fresh());
        $sync->syncCaseNextDate($family->fresh());

        DiaryEntry::query()->firstOrCreate(
            [
                'team_id' => $teamId,
                'case_id' => $civil->id,
                'entry_date' => now()->toDateString(),
                'title' => 'Prepare affidavit',
            ],
            ['body' => 'Collect annexures before evening.'],
        );

        DiaryEntry::query()->firstOrCreate(
            [
                'team_id' => $teamId,
                'case_id' => $family->id,
                'entry_date' => now()->addDay()->toDateString(),
                'title' => 'Call client before mediation',
            ],
            ['body' => 'Confirm settlement points with Meena Desai.'],
        );

        Fee::query()->firstOrCreate(
            [
                'team_id' => $teamId,
                'case_id' => $civil->id,
                'notes' => 'Appearance',
            ],
            [
                'amount' => 15000,
                'type' => 'fee',
                'status' => 'unpaid',
                'fee_date' => now()->toDateString(),
            ],
        );

        Fee::query()->firstOrCreate(
            [
                'team_id' => $teamId,
                'case_id' => $family->id,
                'notes' => 'Retainer',
            ],
            [
                'amount' => 25000,
                'type' => 'retainer',
                'status' => 'paid',
                'fee_date' => now()->subDays(10)->toDateString(),
            ],
        );

        Reminder::query()
            ->where('team_id', $teamId)
            ->whereIn('title', ['Patel evidence hearing', 'Desai mediation reminder'])
            ->delete();

        $this->seedDocument($teamId, $civil->id);
    }

    private function platformAdmin(): User
    {
        $admin = User::query()->where('email', 'mayurprajapati2190@gmail.com')->first();

        if (! $admin) {
            $admin = new User;
            $admin->forceFill([
                'name' => 'Mayur Prajapati',
                'email' => 'mayurprajapati2190@gmail.com',
                'password' => 'Mayur@2190',
                'is_admin' => true,
                'email_verified_at' => now(),
            ])->save();
        } else {
            $admin->forceFill([
                'name' => 'Mayur Prajapati',
                'password' => 'Mayur@2190',
                'is_admin' => true,
                'email_verified_at' => $admin->email_verified_at ?? now(),
            ])->save();
        }

        $this->ensurePersonalTeam($admin);

        return $admin->fresh();
    }

    private function ensurePersonalTeam(User $user): void
    {
        if ($user->current_team_id && $user->currentTeam) {
            return;
        }

        $team = $user->personalTeam();

        if (! $team) {
            $team = Team::query()->create([
                'name' => $user->name."'s Team",
                'is_personal' => true,
            ]);

            $team->members()->attach($user, [
                'role' => TeamRole::Owner->value,
            ]);
        }

        $user->switchTeam($team);
    }

    private function seedDocument(int $teamId, int $caseId): void
    {
        $path = 'documents/'.$teamId.'/vakalatnama-patel.txt';

        if (! Storage::disk('local')->exists($path)) {
            Storage::disk('local')->put($path, "Vakalatnama\nPatel vs Shah\nCS/112/2024\n");
        }

        Document::query()->firstOrCreate(
            [
                'team_id' => $teamId,
                'case_id' => $caseId,
                'original_name' => 'vakalatnama-patel.txt',
            ],
            [
                'path' => $path,
                'mime' => 'text/plain',
                'size' => Storage::disk('local')->size($path),
            ],
        );
    }
}
