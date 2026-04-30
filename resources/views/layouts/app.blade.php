<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fitcle - @yield('title', 'Literacy Heaven')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Phosphor Icons for easy UI icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>
    <nav class="navbar">
        <div class="nav-left">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"><i class="ph ph-house"></i> Home</a>
            <a href="{{ route('articles') }}" class="nav-link {{ request()->routeIs('articles') ? 'active' : '' }}"><i class="ph ph-article"></i> Articles</a>
            <a href="{{ route('novel') }}" class="nav-link {{ request()->routeIs('novel') ? 'active' : '' }}"><i class="ph ph-book-open"></i> Novel</a>
        </div>
        <div class="nav-logo">
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/newlog-removebg-preview 1.png') }}" alt="Fitcle Logo" style="height: 48px;">
            </a>
        </div>
        <div class="nav-right">
            <a href="{{ route('writer') }}" class="nav-link {{ request()->routeIs('writer') ? 'active' : '' }}"><i class="ph ph-pencil-simple"></i> Writer</a>
            <a href="{{ route('news') }}" class="nav-link {{ request()->routeIs('news') ? 'active' : '' }}"><i class="ph ph-newspaper"></i> News</a>
            <a href="#" class="nav-link"><i class="ph ph-user"></i> Sign in/Sign up</a>
        </div>
    </nav>

    <main class="main-content">
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-left">
            &copy; 2024 Fitcle Indonesia - Smart, Accurate and Educate
        </div>
        <div class="footer-right">
            <a href="#">About Fitcle</a> / <a href="#">Privacy Policy</a> / <a href="#">Contact Us</a>
        </div>
    </footer>

    <a href="https://wa.me/{{ config('contact.whatsapp') }}?text={{ urlencode(config('contact.whatsapp_message')) }}" target="_blank" class="contact-btn">
        Contact Us <i class="ph ph-whatsapp-logo" style="font-size: 1.2rem;"></i>
    </a>
</body>

</html>
