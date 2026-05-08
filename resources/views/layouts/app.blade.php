<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titol', 'La meva App Laravel')</title>
</head>
<body>
    <nav>

        <a href="">Perfil</a>
        <a href="">Calculadora</a>
        <a href="">Articles</a>

    </nav>

    <div class="container">
       @yield('contingut')
    </div>

    <footer>La meva app de laravel</footer>



</body>
</html>