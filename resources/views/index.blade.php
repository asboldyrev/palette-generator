<!DOCTYPE html>
<html data-theme="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Генератор палитры по картинке</title>

	<link rel="icon" href="/logo.svg">

	<!-- Fonts -->
	{{-- <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" /> --}}

	<!-- Styles / Scripts -->
	@vite(['resources/scss/style.scss', 'resources/js/app.js'])

	@if (env('APP_ENV') == 'production' && env('YA_METRIKA'))
		<script type="text/javascript" id="ya-metrika-init" data-counter-id="{{ env('YA_METRIKA') }}"></script>
		<noscript>
			<div><img src="{{ 'https://mc.yandex.ru/watch/' . env('YA_METRIKA') }}" style="position:absolute; left:-9999px;" alt="" /></div>
		</noscript>
	@endif

</head>

<body class="has-navbar-fixed-top">
	<div class="h-100" id="app"></div>
</body>

</html>
