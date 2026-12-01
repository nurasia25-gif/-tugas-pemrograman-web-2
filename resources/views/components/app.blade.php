<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>nur asia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.datatables.net/3.1.5/css/dataTables.bootstrap5.min.css">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand fw-bold" href="{{ route('film.index') }}">
                FILM APP
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMenu" aria-controls="navbarMenu"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('film.index') }}">
                            Film
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('aktor.index') }}">
                            Aktor
                        </a>
                    </li>

                    <li class="nav-item">
                         <a class="nav-link" href="{{ route('peran.index') }}">
                             Peran
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- Header -->
    <div class="bg-primary py-5 text-center text-white">
        <h1 class="fw-bold">{{ $title }}</h1>
    </div>

    <!-- Content -->
    <div class="container my-5">
        {{ $slot }}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    
    <script src="https://cdn.datatables.net/3.1.6/js/dataTables.js"></script>

    <script src="https://code.jquery.com/jquery-4.0.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.datatables.net/3.1.5/js/dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/3.1.5/js/dataTables.bootstrap5.min.js"></script>

    <script>
         new DataTable('#example');
    </script>

</body>

</html>
