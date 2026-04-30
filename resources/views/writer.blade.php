@extends('layouts.app')

@section('title', 'Writer')

@section('content')
<div class="writer-section">
    <h2>Penulis Novel Terbaik di GoodDreamer</h2>
    
    <div class="writer-cards">
        <div class="writer-card">
            <img src="{{ asset('images/1668601601_gooddreamer_avatar1668601601000.jpg.png') }}" alt="Author" class="writer-avatar">
            <div class="writer-name">aisakurachan</div>
            <div class="writer-desc">Penulis brilian gooddreamer yang imajinasinya tidak mengenal batas - Aisakurachan dengan karya novelnya, Jodohku Lelaki Lumpuh bergenre Romansa. Baca novelnya sekarang di gooddreamer!</div>
            <a href="#" class="writer-link">Selengkapnya</a>
        </div>
        
        <div class="writer-card">
            <img src="{{ asset('images/blank-profile-picture-973460_1280.png-1.png') }}" alt="Author" class="writer-avatar">
            <div class="writer-name">Ika Yuni Anggrahini</div>
            <div class="writer-desc">Penulis brilian gooddreamer yang imajinasinya tidak mengenal batas - IKYURA dengan karya novelnya, Gadis Satu Juta Dollar bergenre Romansa. Baca novelnya sekarang di gooddreamer!</div>
            <a href="#" class="writer-link">Selengkapnya</a>
        </div>
        
        <div class="writer-card">
            <img src="{{ asset('images/Ellipse 1.png') }}" alt="Author" class="writer-avatar">
            <div class="writer-name">Patricia.Alodie</div>
            <div class="writer-desc">Penulis brilian gooddreamer yang imajinasinya tidak mengenal batas - Patricia.Alodie dengan karya novelnya, CINDERELLA TANPA NAMA bergenre Romansa. Baca novelnya sekarang di gooddreamer!</div>
            <a href="#" class="writer-link">Selengkapnya</a>
        </div>
    </div>
</div>

<div class="advantages-section">
    <h3>Advantages Of Reading in Fitcle</h3>
    <p>Baca novel jadi hal yang sangat menyenangkan karena termasuk hobi yang bisa membantumu untuk mengisi waktu luang dan menambah pengetahuan. Sudah jadi rahasia umum kalau baca novel membuat seseorang dapat merasakan berbagai macam emosi dan pengalaman yang mungkin tidak bisa dialami di kehidupan nyata. Saat baca novel, pembaca dapat menemukan kisah-kisah yang menarik, membawa imajinasi ke dunia yang berbeda, dan memberikan hiburan serta inspirasi.</p>
    
    <p>Namun, seringkali baca novel seolah jadi kegiatan yang sulit dilakukan karena harga buku yang terlampau mahal atau bahkan akses toko buku yang susah dijangkau dari tempat tinggal. Sekarang hal tersebut bukan lagi jadi masalah besar karena teknologi semakin maju. Menyalurkan hobi baca novel online di zaman sekarang semakin dipermudah karena ada platform web novel yang dapat diandalkan, yaitu Fitcle</p>
    
    <p>Fitcle menjadi platform untuk membaca novel online pioner dengan novel gratis di dalamnya. Tak perlu ketar-ketir menyisihkan uang, novel online gratis kini bisa kamu nikmati tanpa repot mengeluarkan biaya selangit, dan kamu bisa baca novel tanpa aplikasi. Dengan novel online kamu tidak harus membawa buku kemana-mana, cukup buka aplikasi, semua judul novel online incaranmu sudah tersedia dan siap dibaca. Dengan fitur yang lengkap, mudah digunakan, dan nyaman untuk pengguna, baca novel online jelas bisa dijadikan alternatif untuk membaca judul novel terbaik kesukaanmu.</p>
    
    <p>Siapa sih yang tidak suka baca novel gratis? Fitcle jadi solusi web novel terbaik jika kamu ingin baca novel gratis. Sebagai web novel, GoodDreamer.id menyediakan segudang novel online dan pastinya novel gratis yang mudah diakses siapapun dan kapanpun. Langsung cari judul novel terbaik versimu lalu mulai baca novel online di Fitcle, yuk!</p>
</div>

<a href="#" class="contact-btn">
    Contact Us <i class="ph ph-whatsapp-logo" style="font-size: 1.2rem;"></i>
</a>
@endsection
