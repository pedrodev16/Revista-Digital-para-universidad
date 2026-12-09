<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="{{ config('app.institution_description') }}"><title>@yield('title', config('app.institution_name')) · {{ config('app.institution_short') }}</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
<a class="skip" href="#contenido">Saltar al contenido</a>
<header class="top"><div class="wrap top-inner"><a class="brand" href="{{ route('home') }}"><span class="brand-mark">{{ mb_substr(config('app.institution_short'),0,1) }}</span><span><strong>{{ config('app.institution_name') }}</strong><small>{{ config('app.institution_description') }}</small></span></a><nav aria-label="Navegación principal"><a href="{{ route('home') }}">Inicio</a><a href="{{ route('about') }}">Nosotros</a><a href="{{ route('posts.index') }}">Noticias</a><a href="{{ route('gallery') }}">Galería</a><a href="{{ route('events.index') }}">Agenda</a><a href="#contacto">Contacto</a>@auth<a href="{{ route('admin.dashboard') }}">Administrar</a>@else<a href="{{ route('login') }}">Acceso institucional</a>@endauth</nav></div></header>
<main id="contenido" class="wrap">@if(session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif @yield('content')</main>
<footer id="contacto"><div class="wrap foot"><div><strong>{{ config('app.institution_name') }}</strong><p>{{ config('app.institution_description') }}</p><p>{{ config('app.institution_address') }}</p></div><form method="post" action="{{ route('contact.store') }}" class="contact">@csrf<h2>Escríbenos</h2><label>Nombre<input name="name" required maxlength="120" value="{{ old('name') }}"></label>@error('name')<small class="error">{{ $message }}</small>@enderror<label>Correo institucional o personal<input name="email" type="email" required value="{{ old('email') }}"></label>@error('email')<small class="error">{{ $message }}</small>@enderror<label>Asunto<input name="subject" maxlength="180"></label><label>Mensaje<textarea name="message" required minlength="10" maxlength="5000" rows="3">{{ old('message') }}</textarea></label>@error('message')<small class="error">{{ $message }}</small>@enderror<button>Enviar mensaje</button></form></div><div class="wrap copyright">© {{ date('Y') }} {{ config('app.institution_name') }} · Información institucional</div></footer>
</body></html>
