<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light-mode-only">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <!-- CSRF Token para requisições Ajax -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Gerenciador de Páginas') }} - Laravel + Vue</title>

        <!-- Preconnect para melhor performance (se usar fontes do Google) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body data-color-scheme="light">
        <div id="app"></div>
    </body>
</html>