<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpus App</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">
        <style>
            .poke{

            }
            .poke:hover{
                transform: scale(1.2);
            }
        </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-light mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Music Store</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto">
            <ul class="navbar-nav ml-auto">

    @auth
                <div class="poke">
        <li class="nav-item">
            <a href="{{ route('songs.index') }}" class="nav-link">Songs</a>
        </li>
        </div>
        <div class="poke">
        <li class="nav-item">
            <a href="{{ route('genres.index') }}" class="nav-link">Genres</a>
        </li>
        </div>
    @endauth
    @auth
                <div class="poke">
                <li class="nav-item">
                    <a href="{{ route('cart.index') }}" class="nav-link">Cart</a>
                </li>
                </div>
                @endauth

    @auth
    <div class="poke">
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-warning nav-link">Logout</button>
            </form>
        </li>
    </div>
    @else
        <li class="nav-item">
            <a href="{{ route('login') }}" class="nav-link">Login</a>
        </li>
    @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
</body>
</html>