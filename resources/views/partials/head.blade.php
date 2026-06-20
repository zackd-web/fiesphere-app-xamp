<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="test-head" content="KELIATAN">

<title>{{ $title ?? config('app.name') }}</title>

<!-- ✅ Favicon (pakai satu sumber biar ga konflik) -->
<link rel="icon" href="/favicon.ico">


<!-- Fonts -->
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

<!-- Vite -->
@vite(['resources/css/app.css', 'resources/js/app.js'])

@fluxAppearance