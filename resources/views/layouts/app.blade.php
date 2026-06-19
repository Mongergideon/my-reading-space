<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monger Reading Space</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <div class="logo">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                </svg>
                <a href="https://mongergideontech.space" target="_blank" style="color: inherit; text-decoration: none;">Monger Reading Space</a>
            </div>
            <div class="nav-links">
                <a href="{{ route('test.index') }}" class="btn-nav">Home</a>
                <a href="{{ route('dashboard') }}" class="btn-nav">Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container main-content">
        @yield('content')
    </div>

    <!-- Ensure all scripts are local -->
    <script src="{{ asset('js/app.js') }}"></script>
    @yield('scripts')
</body>
</html>
