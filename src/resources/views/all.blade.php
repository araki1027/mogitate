<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('css/all.css')}}">
    @yield('css')
</head>
<body>
    <header class="mainheader">
        <div class="mogitate">
            <h1>mogitate</h1>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>