<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Auth')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Glassmorphism CSS -->
    <link rel="stylesheet" href="{{ asset('css/glass.css') }}">
</head>

<body class="glass-container">

    <div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
        <div class="glass-form col-md-5">
            @yield('content')
        </div>
    </div>

</body>

</html>
