<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'مطعم الزيتونة')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand navbar-dark bg-success">
        <div class="container flex-wrap">
            <a class="navbar-brand" href="{{ route('home') }}">مطعم الزيتونة</a>
            <ul class="navbar-nav flex-wrap">
                @foreach (['home' => 'الرئيسية', 'meals.index' => 'قائمة الطعام', 'about' => 'من نحن', 'contact' => 'تواصل معنا', 'hours' => 'أوقات العمل'] as $route => $label)
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($route) ? 'active fw-bold' : '' }}" href="{{ route($route) }}">{{ $label }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-light text-center py-3">
        مطعم الزيتونة &copy; {{ date('Y') }}
    </footer>
</body>
</html>
