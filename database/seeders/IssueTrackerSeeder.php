<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Issue;
use App\Models\Comment;
use App\Models\Label;
use App\Models\User;
use App\Enums\StatusEnum;
use App\Enums\PriorityEnum;

class IssueTrackerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get users created by UsersSeeder
        $users = User::orderBy('id')->limit(5)->get();
        
        if ($users->count() < 3) {
            $this->command->error('⚠️  Not enough users found!');
            $this->command->error('Please run UsersSeeder first:');
            $this->command->line('  php artisan db:seed --class=UsersSeeder');
            $this->command->line('OR run all seeders:');
            $this->command->line('  php artisan db:seed');
            return;
        }

        $user1 = $users->get(0);
        $user2 = $users->get(1);
        $user3 = $users->get(2);

        $this->command->info('Using users:');
        $this->command->line("  - {$user1->name} ({$user1->email})");
        $this->command->line("  - {$user2->name} ({$user2->email})");
        $this->command->line("  - {$user3->name} ({$user3->email})");
        $this->command->line('');

        // Create Projects
        $project1 = Project::create([
            'title' => 'Mobile App Development',
            'description' => 'Development of a new mobile application for customer service',
        ]);

        $project2 = Project::create([
            'title' => 'Website Redesign',
            'description' => 'Complete redesign of the company website',
        ]);

        // Create Issues for Project 1
        $issue1 = Issue::create([
            'title' => 'Login Feature Not Working',
            'description' => 'Users are unable to login using their email and password',
            'status' => StatusEnum::OPEN,
            'priority' => PriorityEnum::URGENT,
            'code' => 'ISS-001',
            'due_window' => [
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDays(7)->toDateString(),
            ],
            'project_id' => $project1->id,
            'user_id' => $user1->id,
        ]);

        $issue2 = Issue::create([
            'title' => 'Add Push Notifications',
            'description' => 'Implement push notifications for new messages',
            'status' => StatusEnum::OPEN,
            'priority' => PriorityEnum::MEDIUM,
            'code' => 'iss-002', // Testing mutator - will be converted to uppercase
            'due_window' => [
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDays(14)->toDateString(),
            ],
            'project_id' => $project1->id,
            'user_id' => $user2->id,
        ]);

        $issue3 = Issue::create([
            'title' => 'Optimize Database Queries',
            'description' => 'Improve performance by optimizing slow database queries',
            'status' => StatusEnum::RESOLVED,
            'priority' => PriorityEnum::LOW,
            'code' => 'ISS-003',
            'due_window' => [
                'start_date' => now()->subDays(10)->toDateString(),
                'end_date' => now()->subDays(3)->toDateString(),
            ],
            'project_id' => $project1->id,
            'user_id' => $user1->id,
        ]);

        // Create Issues for Project 2
        $issue4 = Issue::create([
            'title' => 'Design New Homepage',
            'description' => 'Create a modern and responsive homepage design',
            'status' => StatusEnum::OPEN,
            'priority' => PriorityEnum::URGENT,
            'code' => 'ISS-004',
            'due_window' => [
                'start_date' => now()->toDateString(),
                'end_date' => now()->addDays(5)->toDateString(),
            ],
            'project_id' => $project2->id,
            'user_id' => $user3->id,
        ]);

        $issue5 = Issue::create([
            'title' => 'Fix Responsive Issues',
            'description' => 'Fix mobile responsive issues on contact page',
            'status' => StatusEnum::CLOSED,
            'priority' => PriorityEnum::MEDIUM,
            'code' => 'ISS-005',
            'project_id' => $project2->id,
            'user_id' => $user2->id,
        ]);

        // Create Comments
        Comment::create([
            'content' => 'I am investigating this issue now',
            'user_id' => $user1->id,
            'issue_id' => $issue1->id,
        ]);

        Comment::create([
            'content' => 'Found the bug, it is in the authentication middleware',
            'user_id' => $user1->id,
            'issue_id' => $issue1->id,
        ]);

        Comment::create([
            'content' => 'Need to discuss the notification design with the team',
            'user_id' => $user2->id,
            'issue_id' => $issue2->id,
        ]);

        Comment::create([
            'content' => 'This has been completed and tested',
            'user_id' => $user1->id,
            'issue_id' => $issue3->id,
        ]);

        Comment::create([
            'content' => 'Design mockups are ready for review',
            'user_id' => $user3->id,
            'issue_id' => $issue4->id,
        ]);

        // Create Labels
        Label::create([
            'title' => 'Bug',
            'issue_id' => $issue1->id,
        ]);

        Label::create([
            'title' => 'Critical',
            'issue_id' => $issue1->id,
        ]);

        Label::create([
            'title' => 'Feature',
            'issue_id' => $issue2->id,
        ]);

        Label::create([
            'title' => 'Enhancement',
            'issue_id' => $issue2->id,
        ]);

        Label::create([
            'title' => 'Performance',
            'issue_id' => $issue3->id,
        ]);

        Label::create([
            'title' => 'Design',
            'issue_id' => $issue4->id,
        ]);

        Label::create([
            'title' => 'UI/UX',
            'issue_id' => $issue4->id,
        ]);

        Label::create([
            'title' => 'Bug',
            'issue_id' => $issue5->id,
        ]);

        Label::create([
            'title' => 'Mobile',
            'issue_id' => $issue5->id,
        ]);

        $this->command->info('Issue Tracker seeded successfully!');
        $this->command->info('Projects: 2');
        $this->command->info('Issues: 5');
        $this->command->info('Comments: 5');
        $this->command->info('Labels: 9');
    }
}

