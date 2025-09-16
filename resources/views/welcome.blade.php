<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Bugasia</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'EB Garamond', serif;
            background-color: #f8f9fa;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .nav-link {
            font-size: 1.1rem;
        }

        .nav-link:hover {
            text-decoration: underline;
            color: #ffc107 !important;
        }

        .navbar {
            border-bottom: 2px solid #6c757d;
        }
    </style>
</head>
<body>

    <!-- Old-Fashioned Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
        <div class="container-fluid">
            <a class="navbar-brand text-warning" href="#">BUGASIA-HUB</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" 
                    aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link text-light px-3" href="/home">Home</a>
                    <a class="nav-link text-light px-3" href="/about">About</a>
                    <a class="nav-link text-light px-3" href="/about">Contact</a>
                    <a class="nav-link text-light px-3" href="/about">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- React Component Placeholder -->
    <div class="container mt-5">
        <div id="example"></div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Laravel Mix compiled JS (e.g., React App) -->
    <script src="{{ mix('/js/app.js') }}"></script>
</body>
</html>
