<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page_title')</title>
</head>
<body>
    <h1>Texto top no layout</h1>

    <!-- Injeçao de conteudo baseado no layout, com o yield -->
    @yield('content')

    <h1>Texto bottom no layout</h1>
</body>
</html>
