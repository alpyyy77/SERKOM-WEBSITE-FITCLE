<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        // Structured data for home posts
        $posts = [
            [
                'image' => 'https://images.unsplash.com/photo-1579952363873-27f3bade9f55?q=80&w=600&auto=format&fit=crop',
                'category' => 'Sports, Football',
                'title' => 'Elkan Baggott Pilih Berlibur Ketimbang Bela Timnas U-23 Indonesia Lawan Guinea?',
                'shares' => 30, 'comments' => 17, 'likes' => 10
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=600&auto=format&fit=crop',
                'category' => 'Novel, Cerpen',
                'title' => 'Pidi Baiq siap merilis novel terbaru "Dilan 1983 Wo Ai Ni"',
                'shares' => 7, 'comments' => 5, 'likes' => 11
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1529107336196-1801c4021200?q=80&w=600&auto=format&fit=crop',
                'category' => 'Politics',
                'title' => 'Anies Baswedan cagub?: "give me a break"',
                'shares' => 45, 'comments' => 25, 'likes' => 55
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1550252134-2458a2df149b?q=80&w=600&auto=format&fit=crop',
                'category' => 'Nature, Animal',
                'title' => 'Tiger Kills Crocodile And Is Filmed Feasting On It With Her Cubs',
                'shares' => 20, 'comments' => 5, 'likes' => 17
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1493225457124-a1a2a5f08d6c?q=80&w=600&auto=format&fit=crop',
                'category' => 'Entertainment, Conflict',
                'title' => 'Talking About: Dari Lagu ke Lagu Kendrick Lamar vs Drake',
                'shares' => 70, 'comments' => 46, 'likes' => 85
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=600&auto=format&fit=crop',
                'category' => 'Film',
                'title' => 'Sinopsis Menjelang Ajal, Nahas Dagang Pakai Penglaris',
                'shares' => 19, 'comments' => 20, 'likes' => 16
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?q=80&w=600&auto=format&fit=crop',
                'category' => 'Global, Music',
                'title' => 'Phoebe Bridgers, Snail Mail, Alex G & More Featured On Soundtrack For New Film ...',
                'shares' => 25, 'comments' => 17, 'likes' => 23
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1590457632664-9721ad0141cc?q=80&w=600&auto=format&fit=crop',
                'category' => 'Health',
                'title' => 'Vaksinasi yang Diperlukan Sebelum Berangkat Umroh 2024',
                'shares' => 6, 'comments' => 9, 'likes' => 14
            ]
        ];

        return view('home', compact('posts'));
    }

    public function articles()
    {
        $recommendations = [
            [
                'image' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?q=80&w=600&auto=format&fit=crop',
                'title' => 'Kingdom Of The Planet Of The Apes: Sinopsis, Pemeran, dan Review',
                'author' => 'Narothama',
                'author_img' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=100&auto=format&fit=crop'
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?q=80&w=600&auto=format&fit=crop',
                'title' => '4 Hal yang Harus Kalian Coba di Braga',
                'author' => 'Nailah Amanii',
                'author_img' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=100&auto=format&fit=crop'
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1605901309584-818e25960b8f?q=80&w=600&auto=format&fit=crop',
                'title' => '10 Rekomendasi Game Playstation 2 yang Masih Seru!',
                'author' => 'Justinus Hoki',
                'author_img' => 'https://images.unsplash.com/photo-1599566150163-29194dcaad36?q=80&w=100&auto=format&fit=crop'
            ]
        ];

        return view('articles', compact('recommendations'));
    }

    public function news()
    {
        $popularNews = [
            [
                'image' => 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?q=80&w=600&auto=format&fit=crop',
                'title' => 'Lebih Akrab dengan Pengobatan Kepret "Ala" Sinshe Awi (Bagian 1)',
                'shares' => 19,
                'number' => '01'
            ]
        ];

        $newNews = [
            [
                'image' => 'https://images.unsplash.com/photo-1529107336196-1801c4021200?q=80&w=600&auto=format&fit=crop',
                'title' => 'Terima selamat ultah dari Ganjar, Anies ajak sepedahan bareng',
                'date' => '12 Mei 2024'
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1599940824399-b87987ceb72a?q=80&w=600&auto=format&fit=crop',
                'title' => 'Brazil dan Venezuela Kutuk Operasi Israel di Rafah',
                'date' => '12 Mei 2024'
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1541872703-74c5e44368f9?q=80&w=600&auto=format&fit=crop',
                'title' => 'Cina-Prancis suarakan dukungan bagi kemerdekaan Palestina',
                'date' => '12 Mei 2024'
            ]
        ];

        return view('news', compact('popularNews', 'newNews'));
    }

    public function novel()
    {
        $novel = [
            'title' => 'Kesatria Bumi',
            'author' => 'T.R Sue',
            'cover' => 'https://images.unsplash.com/photo-1618666012174-83b441c0bc76?q=80&w=600&auto=format&fit=crop', // Example cover
            'chapters_count' => 173,
            'readers' => 1762,
            'rating' => 5,
            'tags' => ['Fantasy', 'Alternative World', 'Persahabatan', 'Isekai'],
            'synopsis' => 'Berawal dari lima pemuda yang menemukan brosur misterius yang berhasil membawa mereka melarikan diri dari masalah mereka di kehidupan nyata ke sebuah tempat yang tak pernah terpikirkan oleh mereka sebelumnya. Dunia fantasi yang dipenuhi hal-hal yang tidak dapat dipikirkan oleh akal sehat; Curanous Academy. Curanous Academy adalah sebuah academy tersembunyi yang terletak di langit tepat di atas laut kota Ambraust yang terdiri dari lima golongan yang disebut Irgon. - Irgon Hijau : diisi oleh murid berwajah rupawan. - Irgon Jingga : murid-murid yang menyukai kehangatan dan kedamaian. - Irgon Biru diisi : murid yang stabil, cerdas dan penuh percaya diri. - Irgon Merah : murid yang berani dalam mengambil keputusan, penuh semangat, energi dan mengendalikan kekuatan. - Irgon Kuning : orang-orang yang ceria, humoris dan optimis. Bagaimana kisah selanjutnya dan kira-kira di Irgon manakah anda tinggal? Selamat membaca.',
            'chapters' => [
                [
                    'title' => 'Bab 001: Lily Mantica',
                    'date' => '17 Oktober 2022',
                    'preview' => 'Musim gugur tiba...'
                ],
                [
                    'title' => 'Bab 001: Brosur Misterius',
                    'date' => '17 Oktober 2022',
                    'preview' => 'Musim gugur tiba...'
                ],
                [
                    'title' => 'Bab 001: Brosur Misterius',
                    'date' => '17 Oktober 2022',
                    'preview' => 'Musim gugur tiba...'
                ],
                [
                    'title' => 'Bab 001: Brosur Misterius',
                    'date' => '17 Oktober 2022',
                    'preview' => 'Musim gugur tiba...'
                ]
            ]
        ];

        return view('novel', compact('novel'));
    }

    public function writer()
    {
        $writers = [
            [
                'name' => 'aisakurachan',
                'avatar' => 'https://images.unsplash.com/photo-1578339591444-245c36399120?q=80&w=200&auto=format&fit=crop',
                'desc' => 'Penulis brilian gooddreamer yang imajinasinya tidak mengenal batas - Alsakurachan dengan karya novel nya, Jodohku Lelaki Lumpuh bergenre Romansa. Baca novelnya sekarang di gooddreamer!'
            ],
            [
                'name' => 'Ika Yuni Anggrahini',
                'avatar' => 'https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?q=80&w=200&auto=format&fit=crop',
                'desc' => 'Penulis brilian gooddreamer yang imajinasinya tidak mengenal batas - IKYURA dengan karya novel nya, Gadis Satu Juta Dollar bergenre Romansa. Baca novelnya sekarang di gooddreamer!'
            ],
            [
                'name' => 'Patricia.Alodie',
                'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?q=80&w=200&auto=format&fit=crop',
                'desc' => 'Penulis brilian gooddreamer yang imajinasinya tidak mengenal batas - Patricia.Alodie dengan karya novel nya, CINDERELLA TANPA NAMA bergenre Romansa. Baca novelnya sekarang di gooddreamer!'
            ]
        ];

        return view('writer', compact('writers'));
    }
}
