<?php

namespace Database\Seeders;

use App\Models\DocType;
// use App\Models\Project;
// use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // foreach (range(1, 30) as $index) {
        //     Project::create([
        //         'user_id' => 1,
        //         'name' => 'Project ' . $index . ' - ' . fake()->company()
        //     ]);
        // }

        array_map(fn($docType) => DocType::create($docType), $this->docTypes());
    }

    public function docTypes()
    {
        return [
            [
                'name' => 'Characters',
                'slug' => 'characters',
            ],
            [
                'name' => 'Locations',
                'slug' => 'locations',
            ],
            [
                'name' => 'Organizations',
                'slug' => 'organizations',
            ],
            [
                'name' => 'Events',
                'slug' => 'events',
            ],
            [
                'name' => 'Items',
                'slug' => 'items',
            ],
            [
                'name' => 'Chapters',
                'slug' => 'chapters',
            ],
        ];
    }
}
