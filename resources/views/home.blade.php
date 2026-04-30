@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="articles-header">
    <div class="articles-title">
        <h1>Best<br>Article<br>Website</h1>
        <a href="#" class="btn-dark">Read now</a>
    </div>
    <img src="{{ asset('images/image-removebg-preview (31) 1.png') }}" alt="Illustration" class="articles-hero-image">
</div>

<h2 class="section-title">Productivity</h2>
<div class="articles-content">
    <div class="featured-article">
        <img src="{{ asset('images/image 13.png') }}" alt="Productivity" class="feat-image">
        <h2>Little Things Do Make A Difference</h2>
        <p>Why do you want to motivate yourself? Actually, just answering that question fully can be one of the better ways to get your daily motivation</p>
    </div>

    <div class="recommendations">
        <h2 class="section-title" style="font-size: 1.5rem;">Recomendation articles</h2>
        <div class="recommendation-list">
            <div class="recommendation-item">
                <img src="{{ asset('images/image 21.png') }}" alt="Movie">
                <div class="recommendation-info">
                    <h3>Kingdom Of The Planet Of The Apes: Sinopsis, Pemeran, dan Review</h3>
                    <div class="author-info">
                        <img src="{{ asset('images/Ellipse 1.png') }}" alt="Author">
                        Narothama
                    </div>
                </div>
            </div>

            <div class="recommendation-item">
                <img src="{{ asset('images/image 22-2.png') }}" alt="City">
                <div class="recommendation-info">
                    <h3>4 Hal yang Harus Kalian Coba di Braga</h3>
                    <div class="author-info">
                        <img src="{{ asset('images/Ellipse 1-1.png') }}" alt="Author">
                        Nailah Amanii
                    </div>
                </div>
            </div>

            <div class="recommendation-item">
                <img src="{{ asset('images/image 15.png') }}" alt="Game">
                <div class="recommendation-info">
                    <h3>10 Rekomendasi Game Playstation 2 yang Masih Seru!</h3>
                    <div class="author-info">
                        <img src="{{ asset('images/Ellipse 1-2.png') }}" alt="Author">
                        Justinus Hoki
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
