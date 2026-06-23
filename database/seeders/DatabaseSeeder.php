<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $tags = collect([
            ['name' => 'backend', 'color' => '#2563eb'],
            ['name' => 'frontend', 'color' => '#7c3aed'],
            ['name' => 'bug', 'color' => '#dc2626'],
            ['name' => 'feature', 'color' => '#16a34a'],
            ['name' => 'urgent', 'color' => '#ea580c'],
            ['name' => 'qa', 'color' => '#0891b2'],
            ['name' => 'database', 'color' => '#4f46e5'],
            ['name' => 'ui', 'color' => '#db2777'],
        ])->map(fn (array $tag) => Tag::query()->create($tag));

        Project::factory()
            ->count(5)
            ->create()
            ->each(function (Project $project) use ($tags): void {
                Issue::factory()
                    ->count(6)
                    ->for($project)
                    ->create()
                    ->each(function (Issue $issue) use ($tags): void {
                        $issue->tags()->sync(
                            $tags->random(fake()->numberBetween(1, 3))->pluck('id')->all()
                        );

                        Comment::factory()
                            ->count(fake()->numberBetween(1, 4))
                            ->for($issue)
                            ->create();
                    });
            });
    }
}
