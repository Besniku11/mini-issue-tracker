<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mini Issue Tracker')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-shell">
        <header class="topbar">
            <a class="brand" href="{{ route('projects.index') }}">
                <span class="wordmark"><span>Issue</span>Tracker</span>
            </a>

            <nav class="nav-links" aria-label="Primary navigation">
                <a href="{{ route('projects.index') }}" @class(['active' => request()->routeIs('projects.*')])>Projects</a>
                <a href="{{ route('issues.index') }}" @class(['active' => request()->routeIs('issues.*')])>Issues</a>
                <a href="{{ route('tags.index') }}" @class(['active' => request()->routeIs('tags.*')])>Tags</a>
            </nav>
        </header>

        <main class="page">
            @if (session('success'))
                <div class="flash success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
