<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Analyser</title>
    <link rel="stylesheet" href="/build/assets/css/bootstrap.min.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg bg-primary navbar-dark">
        <div class="container-fluid">
            <a href="/" class="navbar-brand">Analyser</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbaeNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle Navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            @php
                $route = request()->route()->getName();
            @endphp

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="#" @class(['nav-link', 'active' => str_contains($route, 'property')])>Biens</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

<script src="/build/assets/js/bootstrap1.min.js"></script>
<script src="/build/assets/js/script.js"></script>
</body>
</html>