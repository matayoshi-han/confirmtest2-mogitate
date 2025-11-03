<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mogitate</title>
    <link rel="stylesheet" href="/src/public/css/common.css" />
    <link rel="stylesheet" href="/src/public/css/sanitaize.css">
    @yield('css')
</head>

<body>
    <div class="app">
        <header class="header">
            <h1 class="header__heading">mogitate</h1>
        </header>
        <div class="form__header">
            @yield('header')
            <div class="link">
                @yield('link')
            </div>
        </div>
        <div class="sidebar">
            @yield('sidebar')
        </div>
        <div class="form__content">
            @yield('content')
        </div>
    </div>
</body>

</html>