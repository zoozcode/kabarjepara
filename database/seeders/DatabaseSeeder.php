<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Kategori;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
      User::factory(3)->create();

      //  User::create([
      //   'name'=>'ibnu',
      //   'username'=>'ibnurafi',
      //   'email'=>'ibnu@gmail.com',
      //   'password'=>bcrypt('12345'),
      //  ]);

       Kategori::create([
        'name'=>'web programing',
        'slug'=>'web programing',
       ]);
       Kategori::create([
        'name'=>'web design',
        'slug'=>'web design',
       ]);
       Kategori::create([
        'name'=>'personal',
        'slug'=>'personal',
       ]);

       Post::factory(20)->create();
    //    Post::create([
    //     'title'=>'judul pertama',
    //     'slug'=>'judul pertama',
    //     'excert'=>'lorem10',
    //     'body'=>'membaca adalah bagian',
    //     'kategori_id'=> 1,
    //     'user_id'=>1
    //    ]);
    //    Post::create([
    //     'title'=>'judul kedua',
    //     'slug'=>'judul kedua',
    //     'excert'=>'lorem10',
    //     'body'=>'membaca adalah bagian',
    //     'kategori_id'=> 1,
    //     'user_id'=>1
    //    ]);
    //    Post::create([
    //     'title'=>'judul ketiga',
    //     'slug'=>'judul ketiga',
    //     'excert'=>'lorem10',
    //     'body'=>'membaca adalah bagian',
    //     'kategori_id'=> 2,
    //     'user_id'=>1
    //    ]);
    }
}
