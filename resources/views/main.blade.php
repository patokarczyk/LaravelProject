<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Internet Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
        <div class="container">
            <a class="navbar-brand" href="/">Internet Store</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link text-white" href="/">Shop</a>
                @auth
                    <a class="nav-link text-white" href="/cart">Cart</a>
                    <a class="nav-link text-white" href="/orders">My orders</a>
                    @if(auth()->user()->isAdmin())
                        <a class="nav-link text-white" href="/admin/products">Admin</a>
                    @endif
                    <form action="/logout" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-link nav-link text-white">Logout ({{ auth()->user()->name }})</button>
                    </form>
                @else
                    <a class="nav-link text-white" href="/login">Login</a>
                    <a class="nav-link text-white" href="/register">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @yield('header')
    <hr class="container">
    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
