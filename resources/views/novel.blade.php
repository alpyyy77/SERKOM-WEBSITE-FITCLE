@extends('layouts.app')

@section('title', 'Novel')

@section('content')
<div class="novel-detail-card">
    <img src="{{ asset('images/Group 53.png') }}" alt="Kesatria Bumi" class="novel-cover">
    
    <div class="novel-info">
        <h1>Kesatria Bumi</h1>
        <div class="novel-author">by T.R Sue</div>
        
        <div class="lang-badge">
            <i class="ph ph-globe"></i> Bahasa Indonesia
        </div>
        
        <div class="novel-stats">
            173 Chapter
        </div>
        
        <div style="font-weight: 700; font-size: 0.9rem; margin-bottom: 0.5rem;">Synopsis</div>
        <div class="novel-synopsis">
            Berawal dari lima pemuda yang menemukan brosur misterius yang berhasil membawa mereka melarikan diri dari masalah mereka di kehidupan nyata ke sebuah tempat yang tak pernah terpikirkan oleh mereka sebelumnya. Dunia fantasi yang dipenuhi hal-hal yang tidak dapat dipikirkan oleh akal sehat; Curanous Academy. Curanous Academy adalah sebuah academy tersembunyi yang terletak di langit tepat di atas laut kota Ambraust yang terdiri dari lima golongan yang disebut Irgon. - Irgon Hijau : diisi oleh murid berwajah rupawan. - Irgon Jingga : murid-murid yang menyukai kehangatan dan kedamaian. - Irgon Biru : diisi murid yang stabil, cerdas dan penuh percaya diri. - Irgon Merah : murid yang berani dalam mengambil keputusan, penuh semangat, energi dan mengandalkan kekuatan. - Irgon Kuning : orang-orang yang ceria, humoris dan optimis. Bagaimana kisah selanjutnya dan kira-kira di Irgon manakah anda tinggal? Selamat membaca
        </div>
        
        <div class="novel-metrics">
            <div class="metric-box">
                <div class="metric-value">1762</div>
                <div class="metric-label">Pembaca</div>
            </div>
            <div class="metric-box">
                <div class="metric-value" style="color: #f59e0b;"><i class="ph-fill ph-star"></i> 5</div>
                <div class="metric-label">Lihat Ulasan ></div>
            </div>
        </div>
        
        <div class="novel-tags">
            <span class="tag">Fantasy</span>
            <span class="tag">Alternative World</span>
            <span class="tag">Persahabatan</span>
            <span class="tag">Isekai</span>
        </div>
    </div>
</div>

<div class="chapter-list">
    <div class="chapter-card">
        <div class="chapter-title">Bab 001: Lily Mantica</div>
        <div class="chapter-date">17 Oktober 2022</div>
        <div class="chapter-preview">Musim gugur tiba ...</div>
        <a href="#" class="chapter-read">Open to read</a>
    </div>
    
    <div class="chapter-card">
        <div class="chapter-title">Bab 001: Brosur Misterius</div>
        <div class="chapter-date">17 Oktober 2022</div>
        <div class="chapter-preview">Musim gugur tiba ...</div>
        <a href="#" class="chapter-read">Open to read</a>
    </div>

    <div class="chapter-card">
        <div class="chapter-title">Bab 001: Brosur Misterius</div>
        <div class="chapter-date">17 Oktober 2022</div>
        <div class="chapter-preview">Musim gugur tiba ...</div>
        <a href="#" class="chapter-read">Open to read</a>
    </div>

    <div class="chapter-card">
        <div class="chapter-title">Bab 001: Brosur Misterius</div>
        <div class="chapter-date">17 Oktober 2022</div>
        <div class="chapter-preview">Musim gugur tiba ...</div>
        <a href="#" class="chapter-read">Open to read</a>
    </div>
</div>
@endsection
