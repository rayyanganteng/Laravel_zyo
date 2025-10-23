<?php

namespace Database\Seeders;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

     

       //Category::create([
        //'name'=>'Web Programming',
       // 'slug'=> 'web-programming'
       //]);

      // Post::create([
      //  'title' => 'Keripik Paru Bu Pur',
        ///'author_id' => 1,
        //'category_id' => 1,
        //'slug' => 'keripik-paru-bu-pur',
      //  'body'=>'Within the DatabaseSeeder class, you may use the call method to execute additional seed classes. Using the call method allows you to break up your database seeding into multiple files so that no single seeder class becomes too large. The call method accepts an array of seeder classes that should be executed:'
      // ]);
      
$this->call([
    CategorySeeder::class, UserSeeder::class]);
      Post::factory(100)->recycle([
        Category::all(), 
        User::all()
        
      ])->create();
    }
}
