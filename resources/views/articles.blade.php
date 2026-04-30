@extends('layouts.app')

@section('title', 'Articles')

@section('content')
<div class="hero">
    <h1>Literacy Heaven</h1>
    <p>This is the best place to read, use the filter below to narrow down the results.</p>
</div>

<div class="filters">
    <div class="filter-left">
        <select class="category-select">
            <option>All categories</option>
            <option>Sports</option>
            <option>Novel</option>
            <option>Politics</option>
        </select>
    </div>
    <div class="filter-center">
        <div class="view-toggle">
            <i class="ph ph-squares-four"></i>
        </div>
    </div>
    <div class="filter-right">
        <input type="text" class="search-input" placeholder="Search">
    </div>
</div>

<div class="post-grid">
    <!-- Item 1 -->
    <div class="post-card">
        <img src="{{ asset('images/image 4.png') }}" alt="Football" class="post-image">
        <div class="post-category">Sports, Football</div>
        <div class="post-title">Elkan Baggott Pilih Berlibur Ketimbang Bela Timnas U-23 Indonesia Lawan Guinea?</div>
        <div class="post-meta">
            <span><i class="ph ph-share-network"></i> 30</span>
            <span><i class="ph ph-chat-circle"></i> 17</span>
            <span><i class="ph ph-heart"></i> 10</span>
        </div>
    </div>
    
    <!-- Item 2 -->
    <div class="post-card">
        <img src="{{ asset('images/image 5.png') }}" alt="Book" class="post-image">
        <div class="post-category">Novel, Cerpen</div>
        <div class="post-title">Pidi Baiq siap merilis novel terbaru "Dilan 1983 Wo Ai Ni"</div>
        <div class="post-meta">
            <span><i class="ph ph-share-network"></i> 7</span>
            <span><i class="ph ph-chat-circle"></i> 5</span>
            <span><i class="ph ph-heart"></i> 11</span>
        </div>
    </div>

    <!-- Item 3 -->
    <div class="post-card">
        <img src="{{ asset('images/image 6.png') }}" alt="Politics" class="post-image">
        <div class="post-category">Politics</div>
        <div class="post-title">Anies Baswedan cagub?: "give me a break"</div>
        <div class="post-meta">
            <span><i class="ph ph-share-network"></i> 45</span>
            <span><i class="ph ph-chat-circle"></i> 25</span>
            <span><i class="ph ph-heart"></i> 55</span>
        </div>
    </div>

    <!-- Item 4 -->
    <div class="post-card">
        <img src="{{ asset('images/image 7.png') }}" alt="Tiger" class="post-image">
        <div class="post-category">Nature, Animal</div>
        <div class="post-title">Tiger Kills Crocodile And Is Filmed Feasting On It With Her Cubs</div>
        <div class="post-meta">
            <span><i class="ph ph-share-network"></i> 20</span>
            <span><i class="ph ph-chat-circle"></i> 5</span>
            <span><i class="ph ph-heart"></i> 17</span>
        </div>
    </div>

    <!-- Item 5 -->
    <div class="post-card">
        <img src="{{ asset('images/image 8.png') }}" alt="Music" class="post-image">
        <div class="post-category">Entertainment, Conflict</div>
        <div class="post-title">Talking About: Dari Lagu ke Lagu Kendrick Lamar vs Drake</div>
        <div class="post-meta">
            <span><i class="ph ph-share-network"></i> 70</span>
            <span><i class="ph ph-chat-circle"></i> 46</span>
            <span><i class="ph ph-heart"></i> 85</span>
        </div>
    </div>

    <!-- Item 6 -->
    <div class="post-card">
        <img src="{{ asset('images/image 10.png') }}" alt="Film" class="post-image">
        <div class="post-category">Film</div>
        <div class="post-title">Sinopsis Menjelang Ajal, Nahas Dagang Pakai Penglaris</div>
        <div class="post-meta">
            <span><i class="ph ph-share-network"></i> 19</span>
            <span><i class="ph ph-chat-circle"></i> 20</span>
            <span><i class="ph ph-heart"></i> 16</span>
        </div>
    </div>

    <!-- Item 7 -->
    <div class="post-card">
        <img src="{{ asset('images/image 11.png') }}" alt="Music" class="post-image">
        <div class="post-category">Global, Music</div>
        <div class="post-title">Phoebe Bridgers, Snail Mail, Alex G & More Featured On Soundtrack For New Film ...</div>
        <div class="post-meta">
            <span><i class="ph ph-share-network"></i> 25</span>
            <span><i class="ph ph-chat-circle"></i> 17</span>
            <span><i class="ph ph-heart"></i> 23</span>
        </div>
    </div>

    <!-- Item 8 -->
    <div class="post-card">
        <img src="{{ asset('images/image 12.png') }}" alt="Health" class="post-image">
        <div class="post-category">Health</div>
        <div class="post-title">Vaksinasi yang Diperlukan Sebelum Berangkat Umroh 2024</div>
        <div class="post-meta">
            <span><i class="ph ph-share-network"></i> 6</span>
            <span><i class="ph ph-chat-circle"></i> 9</span>
            <span><i class="ph ph-heart"></i> 14</span>
        </div>
    </div>
</div>
@endsection
