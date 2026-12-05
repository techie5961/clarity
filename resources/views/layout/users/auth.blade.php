<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<meta name="apple-mobile-web-app-title" content="ProfitPort" />
<meta name="format-detection" content="telephone=no">

<meta property="og:title" content="{{ config('app.name') }} - Earn Cash with Daily Tasks & Gift Codes" />
<meta property="og:description" content="Complete daily tasks, spin to win cash, and redeem gift codes from our WhatsApp & Telegram groups. Welcome bonus inside!" />
<meta property="og:image" content="{{ asset(config('settings.logo')) }}" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
<meta property="og:url" content="{{ url('/') }}" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="{{ config('app.name') }}" />

<!-- Twitter Card (optional but recommended) -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ config('app.name') }} - Earn Cash with Daily Tasks & Gift Codes" />
<meta name="twitter:description" content="Daily tasks, spin to win, and gift code redemptions. Join now!" />
<meta name="twitter:image" content="{{ asset(config('settings.logo')) }}" />

<link rel="icon" type="image/png" href="{{ asset('favicon/favicon-96x96.png') }}" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="{{ asset('favicon/favicon.svg') }}" />
<link rel="shortcut icon" href="{{ asset('favicon/favicon.ico') }}" />
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon/apple-touch-icon.png') }}" />
<meta name="apple-mobile-web-app-title" content="{{ ucwords(config('app.name')) }}" />
<link rel="manifest" href="{{ asset('favicon/site.webmanifest') }}" />

<link rel="stylesheet" href="{{ asset('vitecss/fonts/fonts.css?v='.md5_file(public_path('vitecss/fonts/fonts.css')).'') }}">
<link rel="stylesheet" href="{{ asset('vitecss/css/var.css?v='.md5_file(public_path('vitecss/css/var.css')).'') }}">
<link rel="stylesheet" href="{{ asset('vitecss/css/app.min.css?v='.md5_file(public_path('vitecss/css/app.min.css')).'') }}">
<link rel="stylesheet" href="{{ asset('vitecss/css/restyle.css?v='.md5_file(public_path('vitecss/css/restyle.css')).'') }}">
<script src="{{ asset('vitecss/js/app.min.js?v='.md5_file(public_path('vitecss/js/app.min.js')).'') }}"></script>    

{{-- yield css --}}
     @yield('css')
    <title>{{ config('app.name') }} • Users • @yield('title') </title>
    <style>
       main{
        background: var(--bg);
        display:flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap:10px;
       }
       .cont{
        border-color:var(--rgt-01);
        height:45px;
       }
       .cont .inp{
        padding-left:0;
       }
       .cont .inp::placeholder{
        font-weight: 300 !important;
       }
       button.post{
        background:linear-gradient(to right,var(--primary),var(--primary-light));
        height:45px;
       }
    </style>
</head>
<body>
    {{-- include action loader for post requests,get requests and spa loading --}}
    @include('components.utilities',[
        'action_loader' => true
    ])
    <header>

    </header>
    <main>
        {{-- yield main --}}
        @yield('main')
    </main>
    <footer>

    </footer>
  
  {{-- yield js --}}
    @yield('js')
</body>
</html>