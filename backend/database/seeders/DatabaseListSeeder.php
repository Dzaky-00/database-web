<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anime;
use App\Models\Manga;
use App\Models\Vtuber;

class DatabaseListSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Anime
        Anime::create([
            'title' => 'Sousou no Frieren',
            'title_japanese' => '葬送のフリーレン',
            'synopsis' => 'Kisah Frieren, seorang penyihir elf yang berumur panjang...',
            'image_url' => 'https://cdn.myanimelist.net/images/anime/1015/138006.jpg',
            'status' => 'Finished Airing',
            'score' => 9.35,
            'episodes' => 28,
            'studio' => 'Madhouse',
            'aired_from' => '2023-09-29',
        ]);

        // 2. Seed Manga
        Manga::create([
            'title' => 'One Piece',
            'title_japanese' => 'ワンピース',
            'synopsis' => 'Petualangan Monkey D. Luffy untuk menjadi Raja Bajak Laut...',
            'image_url' => 'https://cdn.myanimelist.net/images/manga/2/253146.jpg',
            'status' => 'Publishing',
            'score' => 9.22,
            'author' => 'Eiichiro Oda',
            'published_from' => '1997-07-22',
        ]);

        // 3. Seed VTuber
        Vtuber::create([
            'name' => 'Kobo Kanaeru',
            'agency' => 'Hololive',
            'description' => 'Gadis peri hujan yang tinggal di ruangan paling atas mercusuar...',
            'image_url' => 'https://yt3.googleusercontent.com/12EJA8WzEoo_F2wU-m53o_2xP6uHk79J2Vf8Hl4q64D6FpY2b8XhYf_vMQQN_dM0M7m5H3R_=s900-c-k-c0x00ffffff-no-rj',
            'youtube_channel_url' => 'https://www.youtube.com/@KoboKanaeru',
            'subscriber_count' => 2400000,
            'is_active' => true,
        ]);
    }
}