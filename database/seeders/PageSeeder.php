<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pages')->truncate();

        $page = Page::create([
            'title' => [
                'it' => 'Chi siamo',
            ],
            'slug' => 'chi-siamo',
            'type' => 'static',
            'is_published' => true,
            'meta_title' => '',
            'meta_description' => ''
        ]);
        $page = Page::create([
            'title' => [
                'it' => 'Il nostro progetto',
            ],
            'slug' => 'il-nostro-progetto',
            'type' => 'static',
            'is_published' => true,
            'meta_title' => '',
            'meta_description' => ''
        ]);
        $page = Page::create([
            
            'title' => [
                'it' => 'La nostra storia',
            ],
            'slug' => 'la-nostra-storia',
            'type' => 'static',
            'is_published' => true,
            'meta_title' => '',
            'meta_description' => ''
        ]);
        $page = Page::create([
            'title' => [
                'it' => 'Ritrovarci tra i fili',
            ],
            'slug' => 'ritrovarci-tra-i-fili',
            'type' => 'static',
            'is_published' => true,
            'meta_title' => '',
            'meta_description' => ''
        ]);
        $page = Page::create([
            'title' => [
                'it' => 'La nostra filosofia',
            ],
            'slug' => 'la-nostra-filosofia',
            'type' => 'static',
            'is_published' => true,
            'meta_title' => '',
            'meta_description' => ''
        ]);
        $page = Page::create([            
            'title' => [
                'it' => 'Termini e condizioni',
            ],
            'slug' => 'termini-e-condizioni',
            'type' => 'static',
            'is_published' => true,
            'meta_title' => '',
            'meta_description' => ''
        ]);
        $page = Page::create([            
            'title' => [
                'it' => 'Privacy policy',
            ],
            'slug' => 'privacy-policy',
            'type' => 'static',
            'is_published' => true,
            'meta_title' => '',
            'meta_description' => ''
        ]);      
        $page = Page::create([            
            'title' => [
                'it' => 'Politica dei cookie UE',
            ],
            'slug' => 'politica-dei-cookie-ue',
            'type' => 'static',
            'is_published' => true,
            'meta_title' => '',
            'meta_description' => ''
        ]);    

        $page = Page::create([            
            'title' => [
                'it' => 'I nostri marchi di filati, ferri e uncinetti',
            ],
            'slug' => 'i-nostri-marchi-di-filati-ferri-e-uncinetti',
            'type' => 'static',
            'is_published' => true,
            'meta_title' => '',
            'meta_description' => ''
        ]);    

        $page = Page::create([
            'title' => [
                'it' => 'Settembre 2026 - corsi di maglia uncinetto workshop e molto altro',
            ],
            'slug' => 'settembre 2026 corsi di maglia uncinetto workshop e molto altro',
            'type' => 'event',
            'json_content' => 
            [
                [
                    'attributes' => [
                        [
                            'body' => 'Principianti venerdì 18 dalle 10.30 alle 12.30 e/o mercoledì 15 dalle 17:00 alle 19:00 costo 20 euro',
                            'image' => 'https://picsum.photos/id/1/2500/1667',
                            'title' => 'Provaci anche tu!! Scuola di maglia',
                        ],
                        [
                            'body' => 'Principianti martedì 15<br>dalle 10.30 alle 12.30 e/o<br>giovedì 10 dalle 17.00 alle 19.00- costo 20 euro',
                            'image' => 'https://picsum.photos/id/2/2500/1667',
                            'title' => 'Provaci anche tu!! Scuola di maglia',
                        ],
                    ],
                    'col_num' => 2,
                ],
                [
                    'attributes' => [
                        [
                            'body' => 'Principianti venerdì 18 dalle 10.30 alle 12.30 e/o mercoledì 15 dalle 17:00 alle 19:00 costo 20 euro',
                            'image' => 'https://picsum.photos/id/10/2500/1667',
                            'title' => 'Non è mai troppo tardi! Scuola di uncinetto',
                        ],
                    ],
                    'col_num' => 1,
                ],
            ],            
            'is_published' => true,
            'meta_title' => '',
            'meta_description' => ''
        ]);
    }
}
