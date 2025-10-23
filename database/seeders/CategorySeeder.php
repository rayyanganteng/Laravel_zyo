<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
               // Category::factory(3)->create(),
            Category::create([
                'name' => 'Web Programming',
                'slug' => 'web-programming',
                'color' => 'red'
            ]);
            Category::create([
                'name' => 'UI UX',
                'slug' => 'ui-ux',
                'color' => 'blue'
            ]);
            Category::create([
                'name' => 'Machine Learning',
                'slug' => 'machine-learning',
                'color' => 'purple'
            ]);
            Category::create([
                'name' => 'Data Structure',
                'slug' => 'data-structure',
                'color' => 'yellow'
            ]);
            
    }
}
