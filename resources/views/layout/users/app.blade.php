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

<title>{{ config('app.name') }} • Users • @yield('title') </title>

{{-- yield css --}}
     @yield('css')
     {{-- stack css --}}
     @stack('css')
     <style>
          .swiper{
            padding-bottom:20px;
        }
        .swiper-pagination{
           padding:0 !important;
           bottom:0 !important
        }
        .swiper-pagination-bullet{
            height:5px;
            width:10px;
            border-radius:1000px;
            background:var(--rgt-04);
            transition:all 0.5s ease;
        }
        .swiper-pagination-bullet-active{
            background:var(--primary);
            width:20px;
        }
        .swiper-slide{
            transition:all 0.5s ease;
        }
        .swiper-slide-prev,.swiper-slide-next{
           transform:scaleY(0.7) !important

        }
     </style>
</head>
<body x-data="{ 
    Nav : window.innerWidth < 800 ? false : true,
    Tutorial : {{ Auth::guard('users')->user()->tutored == 'false' ? 'true' : 'false' }},
    Tutored : {{ Auth::guard('users')->user()->tutored }}

 }" x-init="
 if(Tutorial){
        $el.classList.add('overflow-hidden');

 }
 $watch('Nav', (value) => {
    if(value && window.innerWidth < 800){
        $el.classList.add('overflow-hidden');
    }else{
        $el.classList.remove('overflow-hidden');

    }
 });
 
 $watch('Tutorial', (value) => {
    if(value){
        $el.classList.add('overflow-hidden');
    }else{
        $el.classList.remove('overflow-hidden');

    }
 })

 " x-on:vitecss:navigated.document="
 if(window.innerWidth < 800){
    Nav = false;
 }
 ">
    {{-- include general codes --}}
    @include('components.utilities',[
        'general_codes' => true
    ])
     {{-- include users only codes --}}
    @include('components.utilities',[
        'users_codes' => true
    ])
     {{-- include action loader for post requests,get requests and spa loading --}}
    @include('components.utilities',[
        'action_loader' => true
    ])
    {{-- tutorial --}}
    <section x-show="Tutorial" class="pos-fixed p-15px inset-0 z-index-5000 bg space-between column g-10px">
        {{-- new row --}}
        <div class="row align-center g-10px space-between">
           <img src="{{ asset(config('settings.logo')) }}" alt="" class="h-25px no-shrink no-select">

           <span x-on:click="
           if(!Tutored){
            SendGetRequest('{{ url('users/get/tutored/process') }}')
           }
           Tutorial = false" class="c-dim font-weight-800">SKIP</span>
        </div>
        {{-- swiper --}}
        <div x-data="{ 
            TutorialSwiper : false
         }" x-init="
        TutorialSwiper = new Swiper('.tutorial-swiper',{
            slidesPerView : 1,
            spaceBetween :20,
            loop : true,
            autoplay : {
                delay : 5000,
                disableOnInteraction : false
            },
            pagination : {
                el : '.tutorials-pagination'
            }
        })
        " class="swiper w-full no-select tutorial-swiper">
            <div class="swiper-wrapper">
                  {{-- new --}}
        <div class="w-full swiper-slide flex-auto justify-center column align-center g-10px">
            <div class="h-150px w-150px column align-center justify-center bg-primary-01 circle">
                <div style="color:var(--primary-text);background:linear-gradient(to bottom right,var(--primary-light),var(--primary))" class="br-20px column w-100px h-100px align-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 20 20">
  <g fill="currentColor">
    <polyline points="3 6 4.5 7.5 8 3.5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></polyline>
    <rect x="3" y="12" width="4" height="4" rx="1" ry="1" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" fill="currentColor"></rect>
    <line x1="11" y1="6" x2="17" y2="6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></line>
    <line x1="11" y1="14" x2="17" y2="14" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></line>
  </g>
</svg>
                </div>
            </div>
            <strong class="font-size-1rem text-align-center font-weight-900">One App, Limitless Opportunities</strong>
            <span class="text-align-center c-dim">Earn real money by completing simple social tasks, referring friends and families, buying affordable airtime and data all in one app.</span>
        </div>

        @if ($free_settings->upgrade == 'on')
               {{-- new --}}
        <div class="w-full swiper-slide flex-auto justify-center column align-center g-10px">
            <div class="h-150px w-150px column align-center justify-center bg-primary-01 circle">
                <div style="color:var(--primary-text);background:linear-gradient(to bottom right,var(--primary-light),var(--primary))" class="br-20px column w-100px h-100px align-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 20 20">
  <g fill="currentColor">
    <polyline points="4 11 8 15 16 5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></polyline>
  </g>
</svg>
                </div>
            </div>
            <strong class="font-size-1rem text-align-center font-weight-900">Activate Your Account</strong>
            <span class="text-align-center c-dim">A one-time fee unlocks tasks and withdrawals &mdash; this filters out bots and protects real earners.</span>
        </div>
        @else
               {{-- new --}}
        <div class="w-full swiper-slide flex-auto justify-center column align-center g-10px">
            <div class="h-150px w-150px column align-center justify-center bg-primary-01 circle">
                <div style="color:var(--primary-text);background:linear-gradient(to bottom right,var(--primary-light),var(--primary))" class="br-20px column w-100px h-100px align-center justify-center">
                   <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 20 20">
  <g fill="currentColor">
    <path d="m17.999,10c0-1.097-.567-2.113-1.465-2.707.215-1.054-.103-2.174-.878-2.95-.775-.776-1.896-1.094-2.95-.878-.593-.897-1.609-1.464-2.706-1.464s-2.113.567-2.706,1.464c-1.053-.216-2.174.102-2.95.878s-1.093,1.896-.878,2.949c-.897.593-1.465,1.61-1.465,2.707s.567,2.113,1.465,2.707c-.215,1.054.103,2.174.878,2.95s1.898,1.092,2.95.878c.593.897,1.609,1.464,2.706,1.464s2.113-.568,2.706-1.465c1.059.214,2.176-.103,2.95-.878.776-.776,1.094-1.896.878-2.95.897-.593,1.465-1.609,1.465-2.707Zm-4.218-1.875l-4,5c-.178.222-.442.358-.726.374-.019,0-.037.001-.056.001-.265,0-.52-.105-.707-.293l-2-2c-.391-.391-.391-1.023,0-1.414s1.023-.391,1.414,0l1.21,1.21,3.302-4.127c.347-.43.975-.502,1.406-.156.431.345.501.974.156,1.405Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
                </div>
            </div>
            <strong class="font-size-1rem text-align-center font-weight-900">Your Account Is Ready</strong>
            <span class="text-align-center c-dim">No activation fee, no hidden charges. Your account is free to use!</span>
        <span class="text-align-center c-dim">Start exploring available tasks, earning rewards and enjoying seamless withdrawals.</span>
        </div>
        @endif

                {{-- new --}}
        <div class="w-full swiper-slide flex-auto justify-center column align-center g-10px">
            <div class="h-150px w-150px column align-center justify-center bg-primary-01 circle">
                <div style="color:var(--primary-text);background:linear-gradient(to bottom right,var(--primary-light),var(--primary))" class="br-20px column w-100px h-100px align-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 18 18">
  <g fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.8952 2.61429C12.0034 2.59589 12.1118 2.65071 12.1612 2.74939L11.8952 2.61429ZM11.8952 2.61429L5.33339 3.73425C5.33332 3.73426 5.33345 3.73424 5.33339 3.73425C3.98557 3.96477 3 5.13263 3 6.49998C3 6.91419 2.66421 7.24998 2.25 7.24998C1.83579 7.24998 1.5 6.91419 1.5 6.49998C1.5 4.40139 3.01253 2.60926 5.08061 2.2557L11.6428 1.13567C12.4025 1.00613 13.1582 1.38928 13.5028 2.07857C13.6881 2.44905 13.5379 2.89956 13.1674 3.0848C12.7969 3.27004 12.3464 3.11987 12.1612 2.74939" fill="currentColor"></path> <path d="M16.5 11.5H14C13.172 11.5 12.5 10.828 12.5 10C12.5 9.172 13.172 8.5 14 8.5H16.5C17.052 8.5 17.5 8.948 17.5 9.5V10.5C17.5 11.052 17.052 11.5 16.5 11.5Z" fill="currentColor"></path> <path d="M16.5 13H14C12.3436 13 11 11.6564 11 10C11 8.34357 12.3436 7 14 7H16.5V6.75C16.5 5.233 15.267 4 13.75 4H4.25C2.733 4 1.5 5.233 1.5 6.75V13.25C1.5 14.767 2.733 16 4.25 16H13.75C15.267 16 16.5 14.767 16.5 13.25V13Z" fill="currentColor"></path></g>
</svg>
                </div>
            </div>
            <strong class="font-size-1rem text-align-center font-weight-900">Earn Everyday</strong>
            <span class="text-align-center c-dim">Complete tasks, submit proof, get paid to your wallet. Refer friend and earn instant commissions.</span>
        </div>
        
            {{-- new --}}
        <div class="w-full swiper-slide flex-auto justify-center column align-center g-10px">
            <div class="h-150px w-150px column align-center justify-center bg-primary-01 circle">
                <div style="color:var(--primary-text);background:linear-gradient(to bottom right,var(--primary-light),var(--primary))" class="br-20px column w-100px h-100px align-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M15.6449 7.0522C15.474 6.7114 15.1317 6.5 14.7504 6.5H10.2948L10.559 2.0312C10.5844 1.6025 10.3305 1.2148 9.9272 1.0668C9.5244 0.920302 9.0791 1.0507 8.8222 1.3949L2.4492 9.9008C2.2207 10.206 2.185 10.6069 2.3554 10.9477C2.5258 11.2885 2.8686 11.4999 3.2494 11.4999H7.705L7.4408 15.9687C7.4154 16.3974 7.6693 16.7851 8.0726 16.9331C8.1825 16.9731 8.2957 16.9927 8.4076 16.9927C8.705 16.9927 8.9906 16.855 9.1776 16.605L15.5511 8.0991C15.7791 7.7944 15.8153 7.393 15.6449 7.0522Z" fill="currentColor"></path>
  </g>
</svg>
                </div>
            </div>
            <strong class="font-size-1rem text-align-center font-weight-900">Instant Withdrawals</strong>
            <span class="text-align-center c-dim">Cash out from your wallet straight to your Nigerian bank account, fast withdrawals, no hidden fees.</span>
        </div>
       


            </div>
        </div>
      
        {{-- new --}}
        <div class="w-full column g-10px">
            {{-- <div class="row w-full align-center g-10px space-between">

            </div> --}}
            <div class="swiper-pagination tutorials-pagination">

            </div>
            {{-- <button class="bg-primary font-weight-700 uppercase primary-text h-50px br-10px border-none no-select row align-center justify-center g-10px">
                Continue
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
  <g fill="currentColor">
    <line x1="3" y1="10" x2="17" y2="10" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></line>
    <polyline points="12 15 17 10 12 5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></polyline>
  </g>
</svg>
            </button> --}}
        </div>
    </section>
   <header x-bind:style="window.innerWidth < 800 ? {} : {
        'margin-left' : '30%',
        'width' : '70%'
    }" class="pos-sticky top-0 w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 z-index-3000 bg row align-center g-10px space-between p-15px">
    {{-- logo --}}
   <div class="row align-center g-10px">
     <img src="{{ asset(config('settings.logo')) }}" alt="" class="h-25px no-shrink no-select">
     <strong class="font-weight-800 font-size-1rem">{{ config('app.name') }}</strong>
   </div>
   {{-- new --}}
   <div class="row align-center g-10px">
    <div x-bind:class="window.innerWidth > 799 ? 'display-none' : ''" x-on:click="Nav = true;" class="h-40px w-40px border-width-1px border-style-solid border-color-rgt-01 column align-center justify-center circle no-shrink no-select">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 48 48">
  <g fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="M2 25.5H46V22.5H2V25.5Z" fill="currentColor"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12.5H26V9.5H2V12.5Z" fill="currentColor"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M22 38.5H46V35.5H22V38.5Z" fill="currentColor"></path></g>
</svg>
    </div>
    {{-- notifications --}}
    <div class="h-40px w-40px border-width-1px border-style-solid border-color-rgt-01 column align-center justify-center circle no-shrink no-select">
       <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <path d="m22,18c-1.657,0-3-1.343-3-3v-6c0-3.866-3.134-7-7-7h0c-3.866,0-7,3.134-7,7v6c0,1.657-1.343,3-3,3h20Z" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
    <path d="m10.277,22c.346.595.984,1,1.723,1s1.376-.405,1.723-1h-3.445Z" fill="currentColor" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
  </g>
</svg>
    </div>
   </div>

   </header>
         <section  x-on:click="Nav = false;" x-bind:style="window.innerWidth > 799 ? {
                'width' : '30%'
         } : {}" x-transition:enter-start="fade-enter" x-transition:enter-end="fade-enter-end" x-transition:leave-start="fade-leave" x-transition:leave-end="fade-leave-end" x-show="Nav" x-bind:class="window.innerWidth < 800 ? 'transition-all' : ''" class="pos-fixed inset-0 bg-black-transparent z-index-4000">
            <nav x-bind:style="window.innerWidth > 799 ? {
                'width' : '100%'
         } : {}"x-on:click.stop="" x-transition:enter-start="left-enter" x-transition:enter-end="left-enter-end" x-transition:leave-start="left-leave" x-transition:leave-end="left-leave-end" x-show="Nav" x-bind:class="window.innerWidth < 800 ? 'transition-all' : ''" class="w-semi-full overflow-auto no-select column h-full bg-light">
                {{-- new --}}
                <div class="w-full pos-sticky bg-inherit top-0 p-bottom-40px p-15px row g-10px align-center">
                    <img class="h-30px no-shrink" src="{{ asset(config('settings.logo')) }}" alt="">
               <strong class="font-weight-800 font-size-1-3rem">{{ config('app.name') }}</strong>
                </div>
                {{-- <div class="hr m-bottom-10px" vitecss-type="solid"></div> --}}
                {{-- links --}}
                @php
                    $url = url('users/dashboard');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <polyline points="1 11 12 2 23 11" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="2"></polyline>
    <path d="m5,13v7c0,1.105.895,2,2,2h10c1.105,0,2-.895,2-2v-7" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
    <line x1="12" y1="22" x2="12" y2="18" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
  </g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>Dashboard</span>
                    </div>
                </div>
                  {{-- links --}}
                @php
                    $url = url('users/tasks');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
                       <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M6.548,16.5H2.5c-.208,0-.407-.086-.549-.239s-.214-.357-.199-.564c.122-1.719,1.489-2.278,2.487-2.686,.597-.243,1.592-.736,1.558-1.305-.038-.639-.922-.702-1.191-.706-.557-.025-1.201,.214-1.384,.863-.111,.398-.52,.634-.925,.52-.398-.112-.631-.526-.519-.925,.33-1.177,1.45-1.958,2.796-1.958,.019,0,.036,0,.054,0,1.521,.022,2.593,.873,2.667,2.116,.068,1.146-.77,2.083-2.489,2.784-.553,.226-.923,.402-1.164,.6h2.906c.414,0,.75,.336,.75,.75s-.336,.75-.75,.75Z" fill="currentColor"></path>
    <path d="M16.25,6h-6.75c-.414,0-.75-.336-.75-.75s.336-.75,.75-.75h6.75c.414,0,.75,.336,.75,.75s-.336,.75-.75,.75Z" fill="currentColor"></path>
    <path d="M16.25,13.5h-6.75c-.414,0-.75-.336-.75-.75s.336-.75,.75-.75h6.75c.414,0,.75,.336,.75,.75s-.336,.75-.75,.75Z" fill="currentColor"></path>
    <path d="M4.75,8.25c-.414,0-.75-.336-.75-.75V3.708c-.307,.171-.664,.313-1.076,.393-.398,.074-.8-.189-.877-.596-.078-.407,.188-.799,.596-.877,.963-.184,1.439-.97,1.459-1.003,.173-.291,.524-.434,.845-.344,.326,.089,.554,.382,.554,.72V7.5c0,.414-.336,.75-.75,.75Z" fill="currentColor"></path>
  </g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>Tasks</span>
                    </div>
                </div>
                  {{-- links --}}
                @php
                    $url = url('users/task/submissions');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
                     <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20">
  <g fill="currentColor">
    <polyline points="3 6 4.5 7.5 8 3.5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></polyline>
    <rect x="3" y="12" width="4" height="4" rx="1" ry="1" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" fill="currentColor"></rect>
    <line x1="11" y1="6" x2="17" y2="6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></line>
    <line x1="11" y1="14" x2="17" y2="14" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></line>
  </g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>Submitted Tasks</span>
                    </div>
                </div>
                   {{-- links --}}
                @php
                    $url = url('users/advertise');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
                   <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor"><path d="M8.805 10.75L9.787 15.397C9.901 15.937 9.556 16.468 9.015 16.582L8.037 16.789C7.497 16.903 6.966 16.558 6.852 16.017L5.75 10.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M13.75 13.25C13.75 13.25 11.813 10.75 9.5 10.75H5C3.205 10.75 1.75 9.295 1.75 7.5C1.75 5.705 3.205 4.25 5 4.25H9.5C11.812 4.25 13.75 1.75 13.75 1.75V13.25Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M5.75 4.25V10.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M16.3843 6C16.9018 6.2995 17.25 6.8591 17.25 7.5C17.25 8.1409 16.9018 8.7005 16.3843 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path></g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>Place Ads</span>
                    </div>
                </div>
                    {{-- links --}}
                @php
                    $url = url('users/ads');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <circle cx="6" cy="7" r="3" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></circle>
    <line x1="15" y1="7" x2="29" y2="7" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
    <line x1="15" y1="14" x2="29" y2="14" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
    <circle cx="6" cy="21" r="3" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></circle>
    <line x1="15" y1="21" x2="29" y2="21" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
    <line x1="15" y1="28" x2="29" y2="28" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
  </g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>My Ads</span>
                    </div>
                </div>
                 {{-- links --}}
                @php
                    $url = url('users/invite');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
                     <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="18" width="18"><path d="M14 14.252V16.3414C13.3744 16.1203 12.7013 16 12 16C8.68629 16 6 18.6863 6 22H4C4 17.5817 7.58172 14 12 14C12.6906 14 13.3608 14.0875 14 14.252ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11ZM18 17V14H20V17H23V19H20V22H18V19H15V17H18Z"></path></svg>

                    </i>
                    <div class="column flex-auto">
                        <span>Refer & Earn</span>
                    </div>
                </div>
                 {{-- links --}}
                @php
                    $url = url('users/gift/code');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
                     <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <path d="m13,29h-6c-1.657,0-3-1.343-3-3v-9" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
    <path d="m28,17v9c0,1.657-1.343,3-3,3h-6" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
    <rect x="2" y="8" width="28" height="5" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></rect>
    <path d="m7,5c0-1.657,1.343-3,3-3,4.438,0,6,6,6,6h-6c-1.657,0-3-1.343-3-3Z" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
    <path d="m25,5c0-1.657-1.343-3-3-3-4.438,0-6,6-6,6h6c1.657,0,3-1.343,3-3Z" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
    <polyline points="19 8 19 29 13 29 13 8" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polyline>
  </g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>Gift Code</span>
                    </div>
                </div>
                  {{-- links --}}
                @php
                    $url = url('users/wallet');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor"><path d="M2.25 6.49998C2.25 4.76698 3.499 3.28698 5.207 2.99498L11.769 1.87498C12.203 1.80098 12.635 2.01998 12.832 2.41398" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M15.75 11.75V13.25C15.75 14.355 14.855 15.25 13.75 15.25H4.25C3.145 15.25 2.25 14.355 2.25 13.25V6.75C2.25 5.645 3.145 4.75 4.25 4.75H13.75C14.855 4.75 15.75 5.645 15.75 6.75V8.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M15.75 11.75H13C12.034 11.75 11.25 10.966 11.25 10C11.25 9.033 12.034 8.25 13 8.25H15.75C16.302 8.25 16.75 8.698 16.75 9.25V10.75C16.75 11.302 16.302 11.75 15.75 11.75Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path></g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>My Wallet</span>
                    </div>
                </div>
                   {{-- links --}}
                @php
                    $url = url('users/bank');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor"><path d="M17 22V18.5V19" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M7 10.01V10" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M12 8H15" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M9 22V18.7577C7.17531 18.225 5.5 16.5 5 14.4973L2 13V8.09467L6 6.46664V2.5C7.43764 1.78118 9.27279 2.19602 9.9798 4L14.5 4C18.6421 4 22 7.35786 22 11.5C22 15.6421 18.6421 19 14.5 19H13" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path></g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>Bind Bank</span>
                    </div>
                </div>
                  {{-- links --}}
                @php
                    $url = url('users/deposit');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <path d="m19,21H5c-1.105,0-2-.895-2-2V5c0-1.105.895-2,2-2h14c1.105,0,2,.895,2,2v14c0,1.105-.895,2-2,2Z" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
    <line x1="12" y1="8" x2="12" y2="16" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
    <line x1="16" y1="12" x2="8" y2="12" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
  </g>
</svg>

                    </i>
                    <div class="column flex-auto">
                        <span>Fund Wallet</span>
                    </div>
                </div>
                  {{-- links --}}
                @php
                    $url = url('users/withdraw');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <polyline points="12 16 12 1.5 12 2.5" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polyline>
    <polyline points="8 5.5 12 1.5 16 5.5" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polyline>
    <path d="m16,10h2c1.1046,0,2,.8954,2,2v8c0,1.1046-.8954,2-2,2H6c-1.1046,0-2-.8954-2-2v-8c0-1.1046.8954-2,2-2h2" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
  </g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>Withdraw</span>
                    </div>
                </div>
                  {{-- links --}}
                @php
                    $url = url('users/transactions');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <polyline points="10.25 12.75 12.75 15.25 15.25 12.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></polyline>
    <line x1="12.75" y1="15.25" x2="12.75" y2="6.25" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
    <line x1="2.75" y1="9.75" x2="9.25" y2="9.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
    <line x1="2.75" y1="6.25" x2="9.25" y2="6.25" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
    <line x1="2.75" y1="2.75" x2="12.75" y2="2.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
  </g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>Transactions</span>
                    </div>
                </div>
                 
                    {{-- links --}}
                @php
                    $url = url('users/vtu/data');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M10.061,14.47c-.192,0-.384-.073-.531-.22-.282-.283-.777-.283-1.06,0-.293,.293-.768,.292-1.061,0-.293-.293-.293-.768,0-1.061,.85-.85,2.333-.85,3.183,0,.292,.293,.292,.768,0,1.061-.146,.146-.338,.219-.53,.219Z" fill="currentColor"></path>
    <path d="M12.182,12.348c-.192,0-.384-.073-.53-.22-1.462-1.462-3.842-1.462-5.304,0-.293,.293-.768,.293-1.061,0s-.293-.768,0-1.061c2.047-2.047,5.378-2.047,7.425,0,.293,.293,.293,.768,0,1.061-.146,.146-.338,.22-.53,.22Z" fill="currentColor"></path>
    <path d="M14.303,10.227c-.192,0-.384-.073-.53-.22-2.632-2.632-6.914-2.632-9.546,0-.293,.293-.768,.293-1.061,0s-.293-.768,0-1.061c3.217-3.217,8.45-3.217,11.667,0,.293,.293,.293,.768,0,1.061-.146,.146-.338,.22-.53,.22Z" fill="currentColor"></path>
    <path d="M16.425,8.105c-.192,0-.384-.073-.53-.22-3.802-3.801-9.987-3.801-13.789,0-.293,.293-.768,.293-1.061,0s-.293-.768,0-1.061c4.387-4.386,11.523-4.386,15.91,0,.293,.293,.293,.768,0,1.061-.146,.146-.338,.22-.53,.22Z" fill="currentColor"></path>
  </g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>Buy Data</span>
                    </div>
                </div>
                  {{-- links --}}
                @php
                    $url = url('users/vtu/airtime');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
<svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="18" width="18"><path d="M7 4V20H17V4H7ZM6 2H18C18.5523 2 19 2.44772 19 3V21C19 21.5523 18.5523 22 18 22H6C5.44772 22 5 21.5523 5 21V3C5 2.44772 5.44772 2 6 2ZM12 17C12.5523 17 13 17.4477 13 18C13 18.5523 12.5523 19 12 19C11.4477 19 11 18.5523 11 18C11 17.4477 11.4477 17 12 17Z"></path></svg>

                    </i>
                    <div class="column flex-auto">
                        <span>Buy Airtime</span>
                    </div>
                </div>
               
                
                  {{-- links --}}
                @php
                    $url = url('users/profile');
                @endphp
                <div x-on:click="Vitecss.navigate('{{ $url }}')" class="w-full border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-15px row align-center g-20px pc-pointer">
                    <i>
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20">
  <g fill="currentColor">
    <circle cx="10" cy="6" r="3" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></circle>
    <path d="m4,15.393c1.225-2.033,3.454-3.393,6-3.393s4.775,1.36,6,3.393" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
  </g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>My Profile</span>
                    </div>
                </div>
                  {{-- links --}}
                @php
                    $url = url('users/logout');
                @endphp
                <div x-on:click="window.location.href='{{ $url }}'" class="w-full pc-pointer c-red p-15px row align-center g-20px">
                    <i>
<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M11.75,11.5c-.414,0-.75,.336-.75,.75v2.5c0,.138-.112,.25-.25,.25H5.448l1.725-1.069c.518-.322,.827-.878,.827-1.487V5.557c0-.609-.31-1.166-.827-1.487l-1.725-1.069h5.302c.138,0,.25,.112,.25,.25v2.5c0,.414,.336,.75,.75,.75s.75-.336,.75-.75V3.25c0-.965-.785-1.75-1.75-1.75H4.25c-.965,0-1.75,.785-1.75,1.75V14.75c0,.965,.785,1.75,1.75,1.75h6.5c.965,0,1.75-.785,1.75-1.75v-2.5c0-.414-.336-.75-.75-.75Z" fill="currentColor"></path>
    <path d="M17.78,8.47l-2.75-2.75c-.293-.293-.768-.293-1.061,0s-.293,.768,0,1.061l1.47,1.47h-4.189c-.414,0-.75,.336-.75,.75s.336,.75,.75,.75h4.189l-1.47,1.47c-.293,.293-.293,.768,0,1.061,.146,.146,.338,.22,.53,.22s.384-.073,.53-.22l2.75-2.75c.293-.293,.293-.768,0-1.061Z" fill="currentColor"></path>
  </g>
</svg>
                    </i>
                    <div class="column flex-auto">
                        <span>Logout</span>
                    </div>
                </div>
            </nav>
        </section>
    <main x-bind:style="window.innerWidth < 800 ? {} : {
        'margin-left' : '30%',
        'width' : '70%'
    }">
   
        {{-- yield main --}}
        @yield('main')
    </main>
    <footer x-bind:style="window.innerWidth < 800 ? {} : {
        'margin-left' : '30%',
        'width' : '70%'
    }" class="bg c-rgt-07 border-top-width-1px border-top-style-solid border-top-color-rgt-01 p-15px pos-sticky z-index-3000 bottom-0 m-top-auto w-full row align-center space-between">
      @if (url()->current() == url('users/dashboard'))
           <div x-on:click="Vitecss.navigate('{{ url('users/advertise') }}')" style="background:linear-gradient(to right,var(--primary-light),var(--primary));color:var(--primary-text);bottom:calc(100% + 20px)" class="pos-absolute font-weight-700 pc-pointer bottom-20px right-20px br-1000px row align-center g-10px p-10px p-x-15px">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 18 18">
  <g fill="currentColor"><path d="M8.805 10.75L9.787 15.397C9.901 15.937 9.556 16.468 9.015 16.582L8.037 16.789C7.497 16.903 6.966 16.558 6.852 16.017L5.75 10.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M13.75 13.25C13.75 13.25 11.813 10.75 9.5 10.75H5C3.205 10.75 1.75 9.295 1.75 7.5C1.75 5.705 3.205 4.25 5 4.25H9.5C11.812 4.25 13.75 1.75 13.75 1.75V13.25Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M5.75 4.25V10.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M16.3843 6C16.9018 6.2995 17.25 6.8591 17.25 7.5C17.25 8.1409 16.9018 8.7005 16.3843 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path></g>
</svg>
        Place Ads
       </div>
      @endif
       {{-- new --}}
        @php
            $link=url('users/dashboard');
            $class='dashboard';
        @endphp
        <div x-on:click="Vitecss.navigate('{{ $link }}')" class="column {{ ($category ?? 'dashboard') == $class ? 'c-primary' : '' }} pc-pointer no-select w-full align-center">
            <i>
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M7.94127 1.36281C8.56694 0.887445 9.4333 0.886569 10.0591 1.36312L15.3088 5.35287C15.7448 5.68398 16 6.20008 16 6.746V14.25C16 15.7692 14.7692 17 13.25 17H9.75V13.75C9.75 13.3358 9.41421 13 9 13C8.58579 13 8.25 13.3358 8.25 13.75V17H4.75C3.23079 17 2 15.7692 2 14.25V6.746C2 6.19867 2.2559 5.68346 2.69155 5.3526L7.94127 1.36281Z" fill="currentColor"></path>
  </g>
</svg>
            </i>
            <small>Home</small>
            @if (($category ?? 'dashboard') == $class)
                <div class="h-5px m-top-2px w-5px circle bg-primary no-select no-pointer">

                </div>
                @else
                  <div class="h-5px m-top-2px w-5px circle bg-transparent no-select no-pointer">

                </div>
            @endif
        </div>
    {{-- new --}}
        @php
            $link=url('users/tasks');
            $class='task';
        @endphp
        <div x-on:click="Vitecss.navigate('{{ $link }}')" class="column {{ ($category ?? 'dashboard') == $class ? 'c-primary' : '' }} pc-pointer no-select w-full align-center">
            <i>
               <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor"><path d="M3 16C3 14.8954 3.89543 14 5 14H6C7.10457 14 8 14.8954 8 16V16.5119C8 17.3952 7.42066 18.1738 6.5747 18.4276L3 19.5V21H8" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M7 10V3H6L3.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M21 18L14 18" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M21 6L14 6" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path></g>
</svg>
            </i>
            <small>Tasks</small>
            @if (($category ?? 'dashboard') == $class)
                <div class="h-5px m-top-2px w-5px circle bg-primary no-select no-pointer">

                </div>
                @else
                  <div class="h-5px m-top-2px w-5px circle bg-transparent no-select no-pointer">

                </div>
            @endif
        </div>
           {{-- new --}}
        @php
            $link=url('users/invite');
            $class='invite';
        @endphp
        <div x-on:click="Vitecss.navigate('{{ $link }}')" class="column {{ ($category ?? 'dashboard') == $class ? 'c-primary' : '' }} pc-pointer no-select w-full align-center">
            <i>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="CurrentColor" height="18" width="18"><path d="M128,76a44,44,0,1,1-44,44A44,44,0,0,1,128,76Zm48-12h16V80a8,8,0,0,0,16,0V64h16a8,8,0,0,0,0-16H208V32a8,8,0,0,0-16,0V48H176a8,8,0,0,0,0,16Zm45.35,40.11a8,8,0,0,0-6.57,9.21A88.85,88.85,0,0,1,216,128a87.62,87.62,0,0,1-22.24,58.41A79.86,79.86,0,0,0,172,165.1a4,4,0,0,0-4.84.32,59.81,59.81,0,0,1-78.27,0A4,4,0,0,0,84,165.1a79.71,79.71,0,0,0-21.79,21.31A88,88,0,0,1,128,40a88.76,88.76,0,0,1,14.68,1.22,8,8,0,0,0,2.64-15.78,103.92,103.92,0,1,0,85.24,85.24A8,8,0,0,0,221.35,104.11Z"></path></svg>

            </i>
            <small>Invite</small>
            @if (($category ?? 'dashboard') == $class)
                <div class="h-5px m-top-2px w-5px circle bg-primary no-select no-pointer">

                </div>
                @else
                  <div class="h-5px m-top-2px w-5px circle bg-transparent no-select no-pointer">

                </div>
            @endif
        </div>
           {{-- new --}}
        @php
            $link=url('users/wallet');
            $class='finance';
        @endphp
        <div x-on:click="Vitecss.navigate('{{ $link }}')" class="column {{ ($category ?? 'dashboard') == $class ? 'c-primary' : '' }} pc-pointer no-select w-full align-center">
            <i>
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor"><path fill-rule="evenodd" clip-rule="evenodd" d="M11.8952 2.61429C12.0034 2.59589 12.1118 2.65071 12.1612 2.74939L11.8952 2.61429ZM11.8952 2.61429L5.33339 3.73425C5.33332 3.73426 5.33345 3.73424 5.33339 3.73425C3.98557 3.96477 3 5.13263 3 6.49998C3 6.91419 2.66421 7.24998 2.25 7.24998C1.83579 7.24998 1.5 6.91419 1.5 6.49998C1.5 4.40139 3.01253 2.60926 5.08061 2.2557L11.6428 1.13567C12.4025 1.00613 13.1582 1.38928 13.5028 2.07857C13.6881 2.44905 13.5379 2.89956 13.1674 3.0848C12.7969 3.27004 12.3464 3.11987 12.1612 2.74939" fill="currentColor"></path> <path d="M16.5 11.5H14C13.172 11.5 12.5 10.828 12.5 10C12.5 9.172 13.172 8.5 14 8.5H16.5C17.052 8.5 17.5 8.948 17.5 9.5V10.5C17.5 11.052 17.052 11.5 16.5 11.5Z" fill="currentColor"></path> <path d="M16.5 13H14C12.3436 13 11 11.6564 11 10C11 8.34357 12.3436 7 14 7H16.5V6.75C16.5 5.233 15.267 4 13.75 4H4.25C2.733 4 1.5 5.233 1.5 6.75V13.25C1.5 14.767 2.733 16 4.25 16H13.75C15.267 16 16.5 14.767 16.5 13.25V13Z" fill="currentColor"></path></g>
</svg>
            </i>
            <small>Wallet</small>
            @if (($category ?? 'dashboard') == $class)
                <div class="h-5px m-top-2px w-5px circle bg-primary no-select no-pointer">

                </div>
                @else
                  <div class="h-5px m-top-2px w-5px circle bg-transparent no-select no-pointer">

                </div>
            @endif
        </div>
           {{-- new --}}
        @php
            $link=url('users/profile');
            $class='settings';
        @endphp
        <div x-on:click="Vitecss.navigate('{{ $link }}')" class="column {{ ($category ?? 'dashboard') == $class ? 'c-primary' : '' }} pc-pointer no-select w-full align-center">
            <i>
               <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 12 12">
  <g fill="currentColor">
    <circle cx="6" cy="2.491" r="2.5" fill="currentColor" stroke-width="0"></circle>
    <path d="m10.533,8.639c-.932-1.628-2.669-2.639-4.533-2.639s-3.602,1.011-4.533,2.639c-.249.434-.305.954-.154,1.428.15.472.496.863.947,1.072,1.241.574,2.49.861,3.74.861s2.499-.287,3.74-.861h0c.451-.209.796-.6.947-1.072.151-.474.095-.994-.154-1.427Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
            </i>
            <small>Profile</small>
            @if (($category ?? 'dashboard') == $class)
                <div class="h-5px m-top-2px w-5px circle bg-primary no-select no-pointer">

                </div>
                @else
                  <div class="h-5px m-top-2px w-5px circle bg-transparent no-select no-pointer">

                </div>
            @endif
        </div>
    </footer>
   
  {{-- yield js --}}
    @yield('js')
    {{-- stack js --}}
    @stack('js')
</body>
</html>