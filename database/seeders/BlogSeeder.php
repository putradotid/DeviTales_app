<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like;
use Illuminate\Support\Facades\Hash;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Buat User contoh
        $user1 = User::create([
            'name' => 'Putra',
            'email' => 'putra@example.com',
            'password' => Hash::make('putra123'),
            'role' => 'author',
        ]);
        
        $user2 = User::create([
            'name' => 'Devita',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'author',
            
        ]);

        // Buat Kategori
        $categories = [
            Category::create(['name' => 'Teknologi']),
            Category::create(['name' => 'Lifestyle']),
            Category::create(['name' => 'Pendidikan']),
        ];

        // Buat Post
        $post1 = Post::create([
            'title' => 'Belajar Laravel untuk Pemula',
            'content' => 'Laravel adalah framework PHP yang sangat populer...',
            'user_id' => $user1->id,
            'category_id' => $categories[0]->id,
        ]);

        $post2 = Post::create([
            'title' => 'Tips Menulis Blog yang Menarik',
            'content' => 'Menulis blog bukan hanya tentang kata-kata...',
            'user_id' => $user2->id,
            'category_id' => $categories[1]->id,
        ]);
        
        $post3 = Post::create([
            'title' => 'Traveling ke Dieng Wonosobo',
            'content' => 'Dieng Wonosobo adalah destinasi wisata yang menakjubkan...',
            'user_id' => $user1->id,
            'category_id' => $categories[1]->id,
        ]);
        
        $post4 = Post::create([
            'title' => 'Minat Baca Buku di Era Digital',
            'content' => 'Di era digital ini, minat baca buku semakin menurun...',
            'user_id' => $user2->id,
            'category_id' => $categories[2]->id,
        ]);

        // Buat Komentar
        Comment::create([
            'content' => 'Artikel yang sangat bermanfaat!',
            'user_id' => $user2->id,
            'post_id' => $post1->id,
        ]);

        Comment::create([
            'content' => 'Terima kasih atas informasinya!',
            'user_id' => $user1->id,
            'post_id' => $post2->id,
        ]);

        // Buat Like
        Like::create(['user_id' => $user2->id, 'post_id' => $post1->id]);
        Like::create(['user_id' => $user1->id, 'post_id' => $post2->id]);
    }
}