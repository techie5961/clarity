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
    <title>{{ config('app.name') }}: Multi Tasking platform</title>
  <style>
main{
  padding:0;
}
  </style>
</head>
<body>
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
   <header x-data="{ 
    Nav : false
    }" class="pos-sticky z-index-3000 pc-x-padding border-width-1px border-style-solid border-color-rgt-01 row align-center g-10px space-between top-0 left-0 right-0 w-full br-1000px p-15px bg-light box-shadow">
<div class="row align-end g-5px">
<img src="{{ asset(config('settings.logo')) }}" alt="" class="w-30px no-shrink no-select">
<strong class="font-size-1rem font-weight-900 c-primary">{{ config('app.name') }}</strong>
</div>
<div x-show="window.innerWidth > 799" class="row align-center g-30px">
<a href="#" class="c-text pc-pointer no-u">Home</a>
<a href="#services" class="c-text pc-pointer no-u">Services</a>
<a href="#rewards" class="c-text pc-pointer no-u">Rewards</a>
<a href="#tutorials" class="c-text pc-pointer no-u">How it works</a>
<a href="#faqs" class="c-text pc-pointer no-u">FAQs</a>
<button x-on:click="window.location.href='{{ url('login') }}'" class="br-2px p-7px p-x-15px border-width-1px border-style-solid pointer no-select border-color-primary c-primary bg-transparent">
  Log In
</button>
<button x-on:click="window.location.href='{{ url('register') }}'" class="br-2px p-7px p-x-15px bg-primary primary-text border-none pointer no-select">
 Sign Up
</button>
</div>
<div x-on:click="Nav = true;" x-show="window.innerWidth < 800" class="c-primary">
  <svg x-show="!Nav" viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M18 18V20H6V18H18ZM21 11V13H3V11H21ZM18 4V6H6V4H18Z"></path></svg>
<svg x-show="Nav" viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M11.9997 10.5865L16.9495 5.63672L18.3637 7.05093L13.4139 12.0007L18.3637 16.9504L16.9495 18.3646L11.9997 13.4149L7.04996 18.3646L5.63574 16.9504L10.5855 12.0007L5.63574 7.05093L7.04996 5.63672L11.9997 10.5865Z"></path></svg>

</div>
<div x-on:click.outside="Nav = false" x-show="Nav" style="top:calc(100% + 10px);" class="bg-light br-15px p-20px column g-10px pos-absolute left-15px right-15px border-width-1px border-style-solid border-color-rgt-01 box-shadow">
<a x-on:click="Nav = false;" href="#" class="c-text p-10px no-u">Home</a>
<a x-on:click="Nav = false;" href="#services" class="c-text p-10px no-u">Services</a>
<a x-on:click="Nav = false;" href="#rewards" class="c-text p-10px no-u">Rewards</a>
<a x-on:click="Nav = false;" href="#tutorials" class="c-text p-10px no-u">How it works</a>
<a x-on:click="Nav = false;" href="#faqs" class="c-text p-10px no-u">FAQs</a>
<button x-on:click="window.location.href='{{ url('login') }}'" class="br-2px m-top-10px p-7px p-x-15px border-width-1px border-style-solid pointer no-select border-color-primary c-primary bg-transparent">
  Log In
</button>
<button x-on:click="window.location.href='{{ url('register') }}'" class="br-2px p-7px p-x-15px bg-primary primary-text border-none pointer no-select">
 Sign Up
</button>
</div>
   </header>
   <main>
    <section x-bind:class="window.innerWidth < 800 ? 'column align-center text-align-center' : 'row align-center text-align-center'" class="hero  w-full p-15px p-x-20px pc-x-padding p-y-50px bg-primary-005 g-10px">
      {{-- first section --}}
      <div class="w-full column font-size-1rem g-10px align-center text-align-center">
        {{-- new row --}}
        <div class="row c-primary align-center g-5px">
          <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="15" width="15"><path d="M4 12C4 7.58172 7.58172 4 12 4C16.4183 4 20 7.58172 20 12C20 16.4183 16.4183 20 12 20C7.58172 20 4 16.4183 4 12ZM12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2ZM17.4571 9.45711L16.0429 8.04289L11 13.0858L8.20711 10.2929L6.79289 11.7071L11 15.9142L17.4571 9.45711Z"></path></svg>

          <span>Earn from</span>
          <div class="bg-primary primary-text p-5px">Daily tasks</div>
          <span>& Rewards</span>
        </div>
        {{-- new --}}
        <strong class="font-size-1-5rem font-weight-900">Complete daily social media tasks, earn reward, and withdraw instantly.</strong>
        <span>Get paid to like, follow, share and comment on TikTok, Instagram, X, Facebook and YouTube — then spend your earnings on airtime, data and bill payments, or cash out to your bank in seconds.</span>
     <button x-on:click="window.location.href='{{ url('register') }}'" class="br-2px row align-center g-5px justify-center m-top-20px font-size-1rem p-10px p-x-15px bg-primary primary-text border-none pointer no-select">
 Create Account
 <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path></svg>

</button>
      </div>
      {{-- section 2 --}}
      <img src="{{ asset('banners/IMG_5498.png') }}" alt="" class="w-full no-select no-pointer">

    </section>
    {{-- new section --}}
    <section id="services" class="w-full p-20px pc-x-padding g-15px column align-center text-align-center">
      <div class="w-fit p-10px br-1000px bg-primary-01 p-x-20px no-select font-weight-700 c-primary row align-center g-5px">
        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 32 32">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <rect x="3" y="3" width="10" height="10" rx="1.5" ry="1.5" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></rect>
    <rect x="3" y="19" width="10" height="10" rx="1.5" ry="1.5" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></rect>
    <rect x="19" y="3" width="10" height="10" rx="1.5" ry="1.5" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></rect>
    <rect x="19" y="19" width="10" height="10" rx="1.5" ry="1.5" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></rect>
  </g>
</svg>
        Services
      </div>
      <strong class="desc font-weight-900">Everything you need in <span class="c-primary">one wallet</span></strong>
    <span class="opacity-07">Earn from daily tasks, purchase airtime, data and bills &mdash; all in one wallet.</span>
    <div style="grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))" class="grid w-full g-10px">
      {{-- new --}}
      <div class="w-full br-20px bg-light p-20px column align-center g-15px border-width-1px border-style-solid border-color-rgt-01">
        <div class="w-50px h-50px column align-center justify-center circle bg-primary-01 c-primary">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M12.75,2h-.275c-.123-.846-.845-1.5-1.725-1.5h-3.5c-.879,0-1.602,.654-1.725,1.5h-.275c-1.517,0-2.75,1.233-2.75,2.75V14.25c0,1.517,1.233,2.75,2.75,2.75h7.5c1.517,0,2.75-1.233,2.75-2.75V4.75c0-1.517-1.233-2.75-2.75-2.75Zm-5.75,.25c0-.138,.112-.25,.25-.25h3.5c.138,0,.25,.112,.25,.25v1c0,.138-.112,.25-.25,.25h-3.5c-.138,0-.25-.112-.25-.25v-1Zm5.35,5.45l-3.75,5c-.136,.181-.346,.291-.572,.299-.009,0-.019,0-.028,0-.216,0-.422-.093-.564-.256l-1.75-2c-.273-.312-.241-.785,.071-1.058s.785-.242,1.058,.071l1.141,1.303,3.195-4.26c.249-.331,.719-.397,1.05-.15,.331,.249,.398,.719,.15,1.05Z" fill="currentColor"></path>
  </g>
</svg>
        </div>
        <strong class="font-size-1rem font-weight-900">Daily Tasks</strong>
        <span class="opacity-07">Earn from tasks across Tiktok, Instagram, Whatsapp, X, Facebook, Telegram & Youtube &mdash; every day.</span>
      <div class="p-7px p-x-15px c-primary font-size-07rem font-weight-800 br-1000px row align-center g-5px bg-primary-01">
       <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M15.6449 7.0522C15.474 6.7114 15.1317 6.5 14.7504 6.5H10.2948L10.559 2.0312C10.5844 1.6025 10.3305 1.2148 9.9272 1.0668C9.5244 0.920302 9.0791 1.0507 8.8222 1.3949L2.4492 9.9008C2.2207 10.206 2.185 10.6069 2.3554 10.9477C2.5258 11.2885 2.8686 11.4999 3.2494 11.4999H7.705L7.4408 15.9687C7.4154 16.3974 7.6693 16.7851 8.0726 16.9331C8.1825 16.9731 8.2957 16.9927 8.4076 16.9927C8.705 16.9927 8.9906 16.855 9.1776 16.605L15.5511 8.0991C15.7791 7.7944 15.8153 7.393 15.6449 7.0522Z" fill="currentColor"></path>
  </g>
</svg>
        Primary feature
      </div>
      </div>
        {{-- new --}}
      <div class="w-full br-20px bg-light p-20px column align-center g-15px border-width-1px border-style-solid border-color-rgt-01">
        <div class="w-50px h-50px column align-center justify-center circle bg-primary-01 c-primary">
       <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M15.6 11.4946L12.674 10.1956C11.961 9.87858 11.123 10.0816 10.634 10.6896L9.39951 11.8784C8.09251 11.0244 6.97651 9.90744 6.12251 8.59844L7.32613 7.36908C7.93513 6.88108 8.13913 6.04208 7.82313 5.32908L6.52313 2.40108C6.18013 1.62908 5.33814 1.22308 4.51914 1.43408L2.54451 1.94844C1.69851 2.16844 1.15151 2.98844 1.27151 3.85544C2.20551 10.5044 7.50051 15.8004 14.1515 16.7344C14.2315 16.7454 14.3095 16.7504 14.3875 16.7504C15.1615 16.7504 15.8555 16.2284 16.0565 15.4604L16.566 13.4966C16.777 12.6796 16.371 11.8376 15.6 11.4946Z" fill="currentColor"></path>
  </g>
</svg>
        </div>
        <strong class="font-size-1rem font-weight-900">Airtime Top-up</strong>
        <span class="opacity-07">MTN, Airtel, Glo, 9mobile &mdash; instant delivery at discounted rates.</span>
      <div class="p-7px p-x-15px c-primary font-size-07rem font-weight-800 br-1000px row align-center g-5px bg-primary-01">
       <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M15.6449 7.0522C15.474 6.7114 15.1317 6.5 14.7504 6.5H10.2948L10.559 2.0312C10.5844 1.6025 10.3305 1.2148 9.9272 1.0668C9.5244 0.920302 9.0791 1.0507 8.8222 1.3949L2.4492 9.9008C2.2207 10.206 2.185 10.6069 2.3554 10.9477C2.5258 11.2885 2.8686 11.4999 3.2494 11.4999H7.705L7.4408 15.9687C7.4154 16.3974 7.6693 16.7851 8.0726 16.9331C8.1825 16.9731 8.2957 16.9927 8.4076 16.9927C8.705 16.9927 8.9906 16.855 9.1776 16.605L15.5511 8.0991C15.7791 7.7944 15.8153 7.393 15.6449 7.0522Z" fill="currentColor"></path>
  </g>
</svg>
        Instant &bull; Discounted
      </div>
      </div>
        {{-- new --}}
      <div class="w-full br-20px bg-light p-20px column align-center g-15px border-width-1px border-style-solid border-color-rgt-01">
        <div class="w-50px h-50px column align-center justify-center circle bg-primary-01 c-primary">
         <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M10.061,14.47c-.192,0-.384-.073-.531-.22-.282-.283-.777-.283-1.06,0-.293,.293-.768,.292-1.061,0-.293-.293-.293-.768,0-1.061,.85-.85,2.333-.85,3.183,0,.292,.293,.292,.768,0,1.061-.146,.146-.338,.219-.53,.219Z" fill="currentColor"></path>
    <path d="M12.182,12.348c-.192,0-.384-.073-.53-.22-1.462-1.462-3.842-1.462-5.304,0-.293,.293-.768,.293-1.061,0s-.293-.768,0-1.061c2.047-2.047,5.378-2.047,7.425,0,.293,.293,.293,.768,0,1.061-.146,.146-.338,.22-.53,.22Z" fill="currentColor"></path>
    <path d="M14.303,10.227c-.192,0-.384-.073-.53-.22-2.632-2.632-6.914-2.632-9.546,0-.293,.293-.768,.293-1.061,0s-.293-.768,0-1.061c3.217-3.217,8.45-3.217,11.667,0,.293,.293,.293,.768,0,1.061-.146,.146-.338,.22-.53,.22Z" fill="currentColor"></path>
    <path d="M16.425,8.105c-.192,0-.384-.073-.53-.22-3.802-3.801-9.987-3.801-13.789,0-.293,.293-.768,.293-1.061,0s-.293-.768,0-1.061c4.387-4.386,11.523-4.386,15.91,0,.293,.293,.293,.768,0,1.061-.146,.146-.338,.22-.53,.22Z" fill="currentColor"></path>
  </g>
</svg>
        </div>
        <strong class="font-size-1rem font-weight-900">Data Bundles</strong>
        <span class="opacity-07">Daily,weekly and monthly plans for all networks at the best prices</span>
      <div class="p-7px p-x-15px c-primary font-size-07rem font-weight-800 br-1000px row align-center g-5px bg-primary-01">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="CurrentColor" height="12" width="12"><path d="M159.8,151.82a19.67,19.67,0,0,1,3.58,17.05l-12.18,48A20.17,20.17,0,0,1,131.56,232h-7.12a20.17,20.17,0,0,1-19.64-15.13l-12.18-48a19.67,19.67,0,0,1,3.58-17.05,20.17,20.17,0,0,1,16-7.82h31.5A20.17,20.17,0,0,1,159.8,151.82ZM156,116a28,28,0,1,0-28,28A28,28,0,0,0,156,116Zm26,27a8,8,0,1,0,15.41,4.29,72,72,0,1,0-138.74,0A8,8,0,0,0,74,143,56,56,0,1,1,182,143ZM128,24A104,104,0,0,0,70.18,214.46a8,8,0,1,0,8.9-13.3,88,88,0,1,1,97.84,0,8,8,0,0,0,8.9,13.3A104,104,0,0,0,128,24Z"></path></svg>

        All Networks
      </div>
      </div>
    </div>
  </section>

   {{-- new section --}}
    <section id="tutorials" class="w-full p-20px pc-x-padding g-15px column align-center text-align-center">
     
      <strong class="desc font-weight-900">Get Started in <span class="c-primary">3 Simple Steps</span></strong>
    <span class="opacity-07">Sign up, complete daily tasks, and withdraw your earnings in minutes.</span>
    <div style="grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))" class="grid w-full g-10px">
      {{-- new --}}
      <div class="w-full br-20px bg-light p-20px column align-center g-15px border-width-1px border-style-solid border-color-rgt-01">
       <div class="w-full column br-inherit h-150px bg-primary-01 c-primary p-20px justify-center align-center">
        <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="50" width="50"><path d="M14 14.252V16.3414C13.3744 16.1203 12.7013 16 12 16C8.68629 16 6 18.6863 6 22H4C4 17.5817 7.58172 14 12 14C12.6906 14 13.3608 14.0875 14 14.252ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11ZM18 17V14H20V17H23V19H20V22H18V19H15V17H18Z"></path></svg>

       </div>
        <strong class="font-size-1rem font-weight-900">Create an Account</strong>
        <span class="opacity-07">Sign up with your email in less than a minute.</span>
      <div class="p-7px p-x-15px c-primary font-size-07rem font-weight-800 br-1000px row align-center g-5px bg-primary-01">
      <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M9.305,1.848l5.25,1.68c.414,.133,.695,.518,.695,.952v6.52c0,3.03-4.684,4.748-5.942,5.155-.203,.066-.413,.066-.616,0-1.258-.407-5.942-2.125-5.942-5.155V4.48c0-.435,.281-.82,.695-.952l5.25-1.68c.198-.063,.411-.063,.61,0Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
    <polyline points="6.497 9.75 8.106 11.25 11.503 6.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></polyline>
  </g>
</svg>
        Fast & secure registration
      </div>
      </div>
       {{-- new --}}
      <div class="w-full br-20px bg-light p-20px column align-center g-15px border-width-1px border-style-solid border-color-rgt-01">
       <div class="w-full column br-inherit h-150px bg-primary-01 c-primary p-20px justify-center align-center">
        <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="50" width="50"><path d="M19 4H5V20H19V4ZM3 2.9918C3 2.44405 3.44749 2 3.9985 2H19.9997C20.5519 2 20.9996 2.44772 20.9997 3L21 20.9925C21 21.5489 20.5551 22 20.0066 22H3.9934C3.44476 22 3 21.5447 3 21.0082V2.9918ZM11.2929 13.1213L15.5355 8.87868L16.9497 10.2929L11.2929 15.9497L7.40381 12.0607L8.81802 10.6464L11.2929 13.1213Z"></path></svg>
       </div>
        <strong class="font-size-1rem font-weight-900">Complete Daily Tasks</strong>
        <span class="opacity-07">Join groups, Like, follow,share and comment across social media to earn rewards. </span>
      <div class="p-7px p-x-15px c-primary font-size-07rem font-weight-800 br-1000px row align-center g-5px bg-primary-01">
      <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M6.25,2.75h-1c-1.105,0-2,.895-2,2V14.25c0,1.105,.895,2,2,2h7.5c1.105,0,2-.895,2-2V4.75c0-1.105-.895-2-2-2h-1" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
    <rect x="6.25" y="1.25" width="5.5" height="3" rx="1" ry="1" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></rect>
    <polyline points="6.25 10.25 8 12.25 11.75 7.25" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></polyline>
  </g>
</svg>
        New tasks everyday
      </div>
      </div>
         {{-- new --}}
      <div class="w-full br-20px bg-light p-20px column align-center g-15px border-width-1px border-style-solid border-color-rgt-01">
       <div class="w-full column br-inherit h-150px bg-primary-01 c-primary p-20px justify-center align-center">
<svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="50" width="50"><path d="M3.00488 2.99979H21.0049C21.5572 2.99979 22.0049 3.4475 22.0049 3.99979V19.9998C22.0049 20.5521 21.5572 20.9998 21.0049 20.9998H3.00488C2.4526 20.9998 2.00488 20.5521 2.00488 19.9998V3.99979C2.00488 3.4475 2.4526 2.99979 3.00488 2.99979ZM20.0049 11.9998H4.00488V18.9998H20.0049V11.9998ZM20.0049 7.99979V4.99979H4.00488V7.99979H20.0049Z"></path></svg>       </div>
        <strong class="font-size-1rem font-weight-900">Withdraw Instantly</strong>
        <span class="opacity-07">cash out to your bank account in seconds &mdash; fast and easy.</span>
      <div class="p-7px p-x-15px c-primary font-size-07rem font-weight-800 br-1000px row align-center g-5px bg-primary-01">
      <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12">
  <g fill="currentColor">
    <path d="m5.417,11.25l4.833-6.5h-4l.333-4L1.75,7.25h4l-.333,4Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
  </g>
</svg>
        Instant withdrawals
      </div>
      </div>
      
       
    </div>
      <button x-on:click="window.location.href='{{ url('register') }}'" class="br-1000px row align-center g-5px justify-center m-top-20px font-size-1rem p-10px p-x-20px bg-primary primary-text border-none pointer no-select">
 Get Started Now
 <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path></svg>

</button>
<div class="row flex-wrap align-center justify-center g-10px">
  <span class="row ws-nowrap align-center g-5px">
    <svg class="c-primary" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 32 32">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <polyline points="3 17 11 26 29 6" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polyline>
  </g>
</svg>
    Trusted by thousands
  </span>
   <span class="row ws-nowrap align-center g-5px">
    <svg class="c-primary" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 32 32">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <polyline points="3 17 11 26 29 6" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polyline>
  </g>
</svg>
    Instant payouts
  </span>
   <span class="row ws-nowrap align-center g-5px">
    <svg class="c-primary" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 32 32">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <polyline points="3 17 11 26 29 6" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polyline>
  </g>
</svg>
    Secure & private
  </span>
</div>
  </section>
  {{-- new section --}}
    <section class="w-full p-20px pc-x-padding g-15px column">
        <div class="w-fit p-10px br-1000px bg-primary-01 p-x-20px no-select font-weight-700 c-primary row align-center g-5px">
       <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 32 32">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <polygon points="16 2.5 20.224 11.057 29.67 12.43 22.835 19.092 24.448 28.5 16 24.06 7.552 28.5 9.165 19.092 2.33 12.43 11.776 11.057 16 2.5" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polygon>
  </g>
</svg>
        Why Choose Us?
      </div>
      <strong class="desc font-weight-900">Built for earners. <br> Priced for value</strong>
      <div class="column w-fuull border-left-width-3px border-left-style-solid border-left-color-rgt-005">
       {{-- new --}}
        <div class="column w-full g-10px border-left-width-1px border-left-style-solid border-left-color-primary-01 p-10px">
          <div class="row align-center g-5px">
            <div class="row align-center g-5px">
              <svg class="c-primary" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m12,1C5.935,1,1,5.935,1,12s4.935,11,11,11,11-4.935,11-11S18.065,1,12,1Zm-1.951,16.463l-4.463-4.463,1.414-1.414,2.951,2.951,6.955-7.948,1.505,1.317-8.362,9.557Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
            <strong class="font-weight-900 font-size-1rem">Real Paying Tasks</strong>
            </div>
          </div>
            <span>Fresh tasks across Whatsapp, Telegram, Tiktok, Facebook, X, Instagram and Youtube every single day.</span>
          <small class="opacity-07">Earn from social media you already use</small>
        </div>
          {{-- new --}}
        <div class="column p-top-30px w-full g-10px border-left-width-1px border-left-style-solid border-left-color-primary-01 p-10px">
          <div class="row align-center g-5px">
            <div class="row align-center g-5px">
             <svg class="c-primary" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M15.6449 7.0522C15.474 6.7114 15.1317 6.5 14.7504 6.5H10.2948L10.559 2.0312C10.5844 1.6025 10.3305 1.2148 9.9272 1.0668C9.5244 0.920302 9.0791 1.0507 8.8222 1.3949L2.4492 9.9008C2.2207 10.206 2.185 10.6069 2.3554 10.9477C2.5258 11.2885 2.8686 11.4999 3.2494 11.4999H7.705L7.4408 15.9687C7.4154 16.3974 7.6693 16.7851 8.0726 16.9331C8.1825 16.9731 8.2957 16.9927 8.4076 16.9927C8.705 16.9927 8.9906 16.855 9.1776 16.605L15.5511 8.0991C15.7791 7.7944 15.8153 7.393 15.6449 7.0522Z" fill="currentColor"></path>
  </g>
</svg>
            <strong class="font-weight-900 font-size-1rem">Instant Withdrawals</strong>
            </div>
          </div>
            <span>Cash out to your bank the moment you hit the payout threshold.</span>
        </div>
           {{-- new --}}
        <div class="column p-top-30px w-full g-10px border-left-width-1px border-left-style-solid border-left-color-primary-01 p-10px">
          <div class="row align-center g-5px">
            <div class="row align-center g-5px">
           <svg class="c-primary" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="m15.8135,8.0635c-.1924,0-.3838-.0732-.5303-.2197l-5.7705-5.7705c-.0469-.0474-.1104-.0732-.1768-.0732H3.75c-.4141,0-.75-.3359-.75-.75s.3359-.75.75-.75h5.5859c.4629,0,.915.1875,1.2393.5146l5.7686,5.7686c.293.293.293.7676,0,1.0605-.1465.1465-.3379.2197-.5303.2197Z" fill="currentColor" stroke-width="0"></path>
    <path d="m14.1797,9.1191l-5.1045-5.1045c-.3242-.3271-.7764-.5146-1.2393-.5146H2.25c-.4141,0-.75.3359-.75.75v5.5859c0,.4663.1816.9058.5127,1.2373l5.1064,5.1064c.5361.5361,1.2402.8042,1.9443.8042s1.4082-.2681,1.9443-.8042l3.1719-3.1719c1.0723-1.0723,1.0723-2.8164,0-3.8887Zm-8.4297-.1191c-.6904,0-1.25-.5596-1.25-1.25s.5596-1.25,1.25-1.25,1.25.5596,1.25,1.25-.5596,1.25-1.25,1.25Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
            <strong class="font-weight-900 font-size-1rem">Best Prices on Airtime & Data</strong>
            </div>
          </div>
            <span>Purchase airtime and data and pay bills at discounted rate — plus better prices for resellers.</span>
        </div>
        
      </div>
    </section>
      {{-- new section --}}
    <section class="w-full bg-primary-005 p-20px pc-x-padding g-15px column align-center text-align-center">
   <strong class="font-weight-900 font-size-1-5rem">Start Earning fom Daily tasks Today</strong>
   <span class="font-size-1rem">Create a free account, complete simple social media tasks, and withdraw your rewards instantly.</span>
    <button x-on:click="window.location.href='{{ url('register') }}'" class="br-2px row align-center g-5px justify-center m-top-20px font-size-1rem p-10px p-x-15px bg-primary primary-text border-none pointer no-select">
 Create Account
 <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path></svg>

</button>
  </section>
    {{-- new section --}}
    <section id="services" class="w-full p-20px pc-x-padding g-15px column">
      <div class="w-fit p-10px br-1000px bg-primary-01 p-x-20px no-select font-weight-700 c-primary row align-center g-5px">
       <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 18 18">
  <g fill="currentColor"><path d="M12.3181 4.75089C11.2329 3.24959 9.47131 2.26971 7.47751 2.26971C4.17641 2.26971 1.50012 4.94601 1.50012 8.24811C1.50012 9.33511 1.79482 10.3522 2.30292 11.2306C2.65692 11.8956 2.25982 13.4668 1.50012 14.2255C2.53062 14.281 3.88931 13.816 4.49501 13.4227C4.81311 13.6063 5.27912 13.8376 5.87282 14.0045" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M12.4999 7.7467C14.7085 7.7467 16.4995 9.53761 16.4995 11.7463C16.4995 12.4742 16.3022 13.1541 15.9627 13.7425C15.7254 14.1869 15.992 15.2383 16.4995 15.7467C15.8098 15.784 14.9015 15.472 14.4953 15.2099C14.226 15.3654 13.7976 15.5716 13.2377 15.6783C12.9986 15.7236 12.7515 15.7476 12.4991 15.7476C10.2896 15.7476 8.49951 13.9567 8.49951 11.748C8.49951 9.53929 10.2904 7.74841 12.4991 7.74841L12.4999 7.7467Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path></g>
</svg>
        Testimonials
      </div>
      <strong class="desc font-weight-900">What our users have to say</strong>
      <div class="row items-stretch g-10px w-full overflow-auto">
        {{-- new --}}
        <div style="min-width:clamp(300px,80%,300px);max-width:300px;" class="column br-15px g-10px p-20px w-semi-full bg-light border-width-1px border-style-solid border-color-rgt-01">
          {{-- new row --}}
          <div class="row align-center c-gold g-5px">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
          </div>
          {{-- new --}}
          <i>
            "I do TikTok tasks every morning and airtime/data land in seconds. Daily rewards actually pay too."
          </i>
          <div class="hr m-top-auto" vitecss-type="solid"></div>
          <div class="row m-top-auto align-center g-10px">
            <div class="column h-40px w-40px align-center justify-center bg-black c-white circle no-shrink">
              DJ
            </div>
            <div class="column g-5px">
              <strong class="font-weight-900">David James</strong>
              <span class="opacity-07">Verified User</span>
            </div>
          </div>
        </div>
       {{-- new --}}
        <div style="min-width:clamp(300px,80%,300px);max-width:300px;" class="column br-15px g-10px p-20px w-semi-full bg-light border-width-1px border-style-solid border-color-rgt-01">
          {{-- new row --}}
          <div class="row align-center c-gold g-5px">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
          </div>
          {{-- new --}}
          <i>
"Withdrawals hit my bank instantly. Best task + VTU app I've used."          </i>
          <div class="hr m-top-auto" vitecss-type="solid"></div>
          <div class="row align-center g-10px">
            <div class="column h-40px w-40px align-center justify-center bg-black c-white circle no-shrink">
              AJ
            </div>
            <div class="column g-5px">
              <strong class="font-weight-900">Akor Johnson</strong>
              <span class="opacity-07">Verified User</span>
            </div>
          </div>
        </div>
        {{-- new --}}
        <div style="min-width:clamp(300px,80%,300px);max-width:300px;" class="column br-15px g-10px p-20px w-semi-full bg-light border-width-1px border-style-solid border-color-rgt-01">
          {{-- new row --}}
          <div class="row align-center c-gold g-5px">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
  <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <polygon points="23.985 8.692 15.704 7.489 12 -.014 8.296 7.489 .015 8.692 6.008 14.534 4.593 22.781 12 18.889 19.407 22.781 17.992 14.534 23.985 8.692" stroke-width="0" fill="currentColor"></polygon>
  </g>
</svg>
          </div>
          {{-- new --}}
          <i>
"I earn from tasks and resell data here — prices are great and payouts are fast." 
</i>
          <div class="hr m-top-auto" vitecss-type="solid"></div>
          <div class="row align-center g-10px">
            <div class="column h-40px w-40px align-center justify-center bg-black c-white circle no-shrink">
             MO
            </div>
            <div class="column g-5px">
              <strong class="font-weight-900">Michael Ogbu</strong>
              <span class="opacity-07">Verified User</span>
            </div>
          </div>
        </div>
      </div>
    </section>
     {{-- new section --}}
    <section id="faqs" class="w-full p-20px pc-x-padding g-15px column">
      <div class="w-fit p-10px br-1000px bg-primary-01 p-x-20px no-select font-weight-700 c-primary row align-center g-5px">
     <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></circle>
    <circle cx="12" cy="17.25" r="1.25" fill="currentColor" stroke-width="0"></circle>
    <path d="m9.244,8.369c.422-1.608,1.733-2.44,3.201-2.364,1.45.075,2.799.872,2.737,2.722-.089,2.63-2.884,2.273-3.197,4.773h.011" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
  </g>
</svg>
        FAQs
      </div>
      <strong class="desc font-weight-900">Frequently Asked Questions</strong>
      <div class="column align-center g-10px">
        {{-- new --}}
        <div x-data="{ 
          Expand : false
         }" class="w-full transition-all column br-10px">
          {{-- new row --}}
          <div x-on:click="Expand = !Expand;" x-bind:class="Expand ? '' : 'br-bottom-right-10px br-bottom-left-10px'" class="row bg-primary-01 br-top-right-10px br-top-left-10px g-10px w-full p-20px align-center space-between">
            <i class="c-primary transition-all">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></circle>
    <circle cx="12" cy="17.25" r="1.25" fill="currentColor" stroke-width="0"></circle>
    <path d="m9.244,8.369c.422-1.608,1.733-2.44,3.201-2.364,1.45.075,2.799.872,2.737,2.722-.089,2.63-2.884,2.273-3.197,4.773h.011" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
  </g>
</svg>
            </i>
            <span class="font-size-1rem m-right-auto">How do daily tasks work?</span>
            <i x-bind:style="Expand ? {
              'transform' : 'rotate(180deg)'
            } : {
              'transform' : 'rotate(0deg)'

            }" class="transition-all">
<svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z"></path></svg>
            </i>
          </div>
          {{-- new  row--}}
          <div x-show="Expand" class="w-full p-20px br-bottom-right-10px br-bottom-left-10px border-width-1px border-style-solid border-color-primary-01">
            New tasks are posted daily across TikTok, Instagram, X, Facebook and YouTube. Complete a task (like, follow, share, comment) and the reward is credited to your Clarity wallet once you perform the task properly.
          </div>
        </div>

         {{-- new --}}
        <div x-data="{ 
          Expand : false
         }" class="w-full transition-all column br-10px">
          {{-- new row --}}
          <div x-on:click="Expand = !Expand;" x-bind:class="Expand ? '' : 'br-bottom-right-10px br-bottom-left-10px'" class="row bg-primary-01 br-top-right-10px br-top-left-10px g-10px w-full p-20px align-center space-between">
            <i class="c-primary transition-all">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></circle>
    <circle cx="12" cy="17.25" r="1.25" fill="currentColor" stroke-width="0"></circle>
    <path d="m9.244,8.369c.422-1.608,1.733-2.44,3.201-2.364,1.45.075,2.799.872,2.737,2.722-.089,2.63-2.884,2.273-3.197,4.773h.011" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
  </g>
</svg>
            </i>
            <span class="font-size-1rem m-right-auto">How fast is airtime and data delivery?</span>
            <i x-bind:style="Expand ? {
              'transform' : 'rotate(180deg)'
            } : {
              'transform' : 'rotate(0deg)'

            }" class="transition-all">
<svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z"></path></svg>
            </i>
          </div>
          {{-- new  row--}}
          <div x-show="Expand" class="w-full p-20px br-bottom-right-10px br-bottom-left-10px border-width-1px border-style-solid border-color-primary-01">
Deliveries are instant — usually under 5 seconds for all supported networks.
          </div>
        </div>
        
         {{-- new --}}
        <div x-data="{ 
          Expand : false
         }" class="w-full transition-all column br-10px">
          {{-- new row --}}
          <div x-on:click="Expand = !Expand;" x-bind:class="Expand ? '' : 'br-bottom-right-10px br-bottom-left-10px'" class="row bg-primary-01 br-top-right-10px br-top-left-10px g-10px w-full p-20px align-center space-between">
            <i class="c-primary transition-all">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></circle>
    <circle cx="12" cy="17.25" r="1.25" fill="currentColor" stroke-width="0"></circle>
    <path d="m9.244,8.369c.422-1.608,1.733-2.44,3.201-2.364,1.45.075,2.799.872,2.737,2.722-.089,2.63-2.884,2.273-3.197,4.773h.011" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
  </g>
</svg>
            </i>
            <span class="font-size-1rem m-right-auto">Are withdrawals really instant?</span>
            <i x-bind:style="Expand ? {
              'transform' : 'rotate(180deg)'
            } : {
              'transform' : 'rotate(0deg)'

            }" class="transition-all">
<svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z"></path></svg>
            </i>
          </div>
          {{-- new  row--}}
          <div x-show="Expand" class="w-full p-20px br-bottom-right-10px br-bottom-left-10px border-width-1px border-style-solid border-color-primary-01">
Yes — withdrawals are processed instantly to your bank account, 24/7.
          </div>
        </div>

         {{-- new --}}
        <div x-data="{ 
          Expand : false
         }" class="w-full transition-all column br-10px">
          {{-- new row --}}
          <div x-on:click="Expand = !Expand;" x-bind:class="Expand ? '' : 'br-bottom-right-10px br-bottom-left-10px'" class="row bg-primary-01 br-top-right-10px br-top-left-10px g-10px w-full p-20px align-center space-between">
            <i class="c-primary transition-all">
              <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></circle>
    <circle cx="12" cy="17.25" r="1.25" fill="currentColor" stroke-width="0"></circle>
    <path d="m9.244,8.369c.422-1.608,1.733-2.44,3.201-2.364,1.45.075,2.799.872,2.737,2.722-.089,2.63-2.884,2.273-3.197,4.773h.011" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
  </g>
</svg>
            </i>
            <span class="font-size-1rem m-right-auto">How do i fund my wallet?</span>
            <i x-bind:style="Expand ? {
              'transform' : 'rotate(180deg)'
            } : {
              'transform' : 'rotate(0deg)'

            }" class="transition-all">
<svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z"></path></svg>
            </i>
          </div>
          {{-- new  row--}}
          <div x-show="Expand" class="w-full p-20px br-bottom-right-10px br-bottom-left-10px border-width-1px border-style-solid border-color-primary-01">
You can fund your wallet via our multiple payment options such as card, bank transfer, or USSD. Funds reflect instantly.
          </div>
        </div>


      </div>
    </section>

     {{-- new section --}}
    <sections class="w-full p-20px pc-x-padding g-15px column">
     
      <strong class="desc font-weight-900">Contact Us</strong>
      <div style="grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))" class="grid place-center g-10px">
        <div x-on:click="window.open('mailto:{{ 'support@'.explode('/',str_replace(['https://','http://'],'',url('/')))[0] }}')" class="w-full row br-15px align-center g-10px p-15px border-width-1px border-style-solid border-color-rgt-01">
          <div class="column br-1000px h-50px w-50px align-center justify-center c-primary bg-primary-01">
            <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M3 3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3ZM20 7.23792L12.0718 14.338L4 7.21594V19H20V7.23792ZM4.51146 5L12.0619 11.662L19.501 5H4.51146Z"></path></svg>

          </div>
          <div class="column g-5px">
            <strong class="font-weight-900 font-size-1rem">Email</strong>
            <span>{{ 'support@'.explode('/',str_replace(['https://','http://'],'',url('/')))[0] }}</span>
          </div>
        </div>
           <div x-on:click="window.open('https://wa.me/+234{{ ltrim($social_settings->whatsapp_customer_support,'0') }}')" class="w-full row br-15px align-center g-10px p-15px border-width-1px border-style-solid border-color-rgt-01">
          <div class="column br-1000px h-50px w-50px align-center justify-center c-whatsapp bg-green-transparent">
           <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M7.25361 18.4944L7.97834 18.917C9.18909 19.623 10.5651 20 12.001 20C16.4193 20 20.001 16.4183 20.001 12C20.001 7.58172 16.4193 4 12.001 4C7.5827 4 4.00098 7.58172 4.00098 12C4.00098 13.4363 4.37821 14.8128 5.08466 16.0238L5.50704 16.7478L4.85355 19.1494L7.25361 18.4944ZM2.00516 22L3.35712 17.0315C2.49494 15.5536 2.00098 13.8345 2.00098 12C2.00098 6.47715 6.47813 2 12.001 2C17.5238 2 22.001 6.47715 22.001 12C22.001 17.5228 17.5238 22 12.001 22C10.1671 22 8.44851 21.5064 6.97086 20.6447L2.00516 22ZM8.39232 7.30833C8.5262 7.29892 8.66053 7.29748 8.79459 7.30402C8.84875 7.30758 8.90265 7.31384 8.95659 7.32007C9.11585 7.33846 9.29098 7.43545 9.34986 7.56894C9.64818 8.24536 9.93764 8.92565 10.2182 9.60963C10.2801 9.76062 10.2428 9.95633 10.125 10.1457C10.0652 10.2428 9.97128 10.379 9.86248 10.5183C9.74939 10.663 9.50599 10.9291 9.50599 10.9291C9.50599 10.9291 9.40738 11.0473 9.44455 11.1944C9.45903 11.25 9.50521 11.331 9.54708 11.3991C9.57027 11.4368 9.5918 11.4705 9.60577 11.4938C9.86169 11.9211 10.2057 12.3543 10.6259 12.7616C10.7463 12.8783 10.8631 12.9974 10.9887 13.108C11.457 13.5209 11.9868 13.8583 12.559 14.1082L12.5641 14.1105C12.6486 14.1469 12.692 14.1668 12.8157 14.2193C12.8781 14.2457 12.9419 14.2685 13.0074 14.2858C13.0311 14.292 13.0554 14.2955 13.0798 14.2972C13.2415 14.3069 13.335 14.2032 13.3749 14.1555C14.0984 13.279 14.1646 13.2218 14.1696 13.2222V13.2238C14.2647 13.1236 14.4142 13.0888 14.5476 13.097C14.6085 13.1007 14.6691 13.1124 14.7245 13.1377C15.2563 13.3803 16.1258 13.7587 16.1258 13.7587L16.7073 14.0201C16.8047 14.0671 16.8936 14.1778 16.8979 14.2854C16.9005 14.3523 16.9077 14.4603 16.8838 14.6579C16.8525 14.9166 16.7738 15.2281 16.6956 15.3913C16.6406 15.5058 16.5694 15.6074 16.4866 15.6934C16.3743 15.81 16.2909 15.8808 16.1559 15.9814C16.0737 16.0426 16.0311 16.0714 16.0311 16.0714C15.8922 16.159 15.8139 16.2028 15.6484 16.2909C15.391 16.428 15.1066 16.5068 14.8153 16.5218C14.6296 16.5313 14.4444 16.5447 14.2589 16.5347C14.2507 16.5342 13.6907 16.4482 13.6907 16.4482C12.2688 16.0742 10.9538 15.3736 9.85034 14.402C9.62473 14.2034 9.4155 13.9885 9.20194 13.7759C8.31288 12.8908 7.63982 11.9364 7.23169 11.0336C7.03043 10.5884 6.90299 10.1116 6.90098 9.62098C6.89729 9.01405 7.09599 8.4232 7.46569 7.94186C7.53857 7.84697 7.60774 7.74855 7.72709 7.63586C7.85348 7.51651 7.93392 7.45244 8.02057 7.40811C8.13607 7.34902 8.26293 7.31742 8.39232 7.30833Z"></path></svg>

          </div>
          <div class="column g-5px">
            <strong class="font-weight-900 font-size-1rem">Whatsapp</strong>
            <span>+234{{ ltrim($social_settings->whatsapp_customer_support,'0') }}</span>
          </div>
        </div>
       


      </div>
    </section>
   </main>
   <footer class="w-full p-20px pc-x-padding column g-10px bg-rgt-002 border-top-width-1px border-top-style-solid font-size-09rem border-top-color-rgt-01">
   <div x-bind:class="window.innerWidth < 800 ? 'column g-20px' : 'row align-center g-20px space-between'" class="w-full">
 
    <div class="column g-10px w-full">
      <div class="row align-end g-5px">
<img src="{{ asset(config('settings.logo')) }}" alt="" class="w-30px no-shrink no-select">
<strong class="font-size-1rem font-weight-900 c-primary">{{ config('app.name') }}</strong>
</div>
<span>Earn from daily social media tasks, purchase airtime & data &mdash; with instant withdrawals.</span>
  
    </div>

      <div class="column g-10px w-full">
      <strong class="font-weight-800 uppercase">Company</strong>
      <a href="#services" class="no-u c-rgt-07 no-select pointer">Services</a>
      <a href="#tutorial" class="no-u c-rgt-07 no-select pointer">How it works</a>
      <a href="#faqs" class="no-u c-rgt-07 no-select pointer">FAQs</a>
      <a href="#contact" class="no-u c-rgt-07 no-select pointer">Contact us</a>
    </div>

      <div class="column g-10px w-full">
      <strong class="font-weight-800 uppercase">REACH OUT TO US ON:</strong>
      <a target="_blank" href="{{ 'support@'.explode('/',str_replace(['https://','http://'],'',url('/')))[0] }}" class="no-u c-rgt-07 row align-center g-10px no-select pointer">
        <svg class="c-primary" viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="15" width="15"><path d="M3 3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3ZM20 7.23792L12.0718 14.338L4 7.21594V19H20V7.23792ZM4.51146 5L12.0619 11.662L19.501 5H4.51146Z"></path></svg>

        {{ 'support@'.explode('/',str_replace(['https://','http://'],'',url('/')))[0] }}
      </a>
        <a target="_blank" href="https://wa.me/+234{{ ltrim($social_settings->whatsapp_customer_support,'0') }}" class="no-u c-rgt-07 row align-center g-10px no-select pointer">
<svg class="c-whatsapp" viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M7.25361 18.4944L7.97834 18.917C9.18909 19.623 10.5651 20 12.001 20C16.4193 20 20.001 16.4183 20.001 12C20.001 7.58172 16.4193 4 12.001 4C7.5827 4 4.00098 7.58172 4.00098 12C4.00098 13.4363 4.37821 14.8128 5.08466 16.0238L5.50704 16.7478L4.85355 19.1494L7.25361 18.4944ZM2.00516 22L3.35712 17.0315C2.49494 15.5536 2.00098 13.8345 2.00098 12C2.00098 6.47715 6.47813 2 12.001 2C17.5238 2 22.001 6.47715 22.001 12C22.001 17.5228 17.5238 22 12.001 22C10.1671 22 8.44851 21.5064 6.97086 20.6447L2.00516 22ZM8.39232 7.30833C8.5262 7.29892 8.66053 7.29748 8.79459 7.30402C8.84875 7.30758 8.90265 7.31384 8.95659 7.32007C9.11585 7.33846 9.29098 7.43545 9.34986 7.56894C9.64818 8.24536 9.93764 8.92565 10.2182 9.60963C10.2801 9.76062 10.2428 9.95633 10.125 10.1457C10.0652 10.2428 9.97128 10.379 9.86248 10.5183C9.74939 10.663 9.50599 10.9291 9.50599 10.9291C9.50599 10.9291 9.40738 11.0473 9.44455 11.1944C9.45903 11.25 9.50521 11.331 9.54708 11.3991C9.57027 11.4368 9.5918 11.4705 9.60577 11.4938C9.86169 11.9211 10.2057 12.3543 10.6259 12.7616C10.7463 12.8783 10.8631 12.9974 10.9887 13.108C11.457 13.5209 11.9868 13.8583 12.559 14.1082L12.5641 14.1105C12.6486 14.1469 12.692 14.1668 12.8157 14.2193C12.8781 14.2457 12.9419 14.2685 13.0074 14.2858C13.0311 14.292 13.0554 14.2955 13.0798 14.2972C13.2415 14.3069 13.335 14.2032 13.3749 14.1555C14.0984 13.279 14.1646 13.2218 14.1696 13.2222V13.2238C14.2647 13.1236 14.4142 13.0888 14.5476 13.097C14.6085 13.1007 14.6691 13.1124 14.7245 13.1377C15.2563 13.3803 16.1258 13.7587 16.1258 13.7587L16.7073 14.0201C16.8047 14.0671 16.8936 14.1778 16.8979 14.2854C16.9005 14.3523 16.9077 14.4603 16.8838 14.6579C16.8525 14.9166 16.7738 15.2281 16.6956 15.3913C16.6406 15.5058 16.5694 15.6074 16.4866 15.6934C16.3743 15.81 16.2909 15.8808 16.1559 15.9814C16.0737 16.0426 16.0311 16.0714 16.0311 16.0714C15.8922 16.159 15.8139 16.2028 15.6484 16.2909C15.391 16.428 15.1066 16.5068 14.8153 16.5218C14.6296 16.5313 14.4444 16.5447 14.2589 16.5347C14.2507 16.5342 13.6907 16.4482 13.6907 16.4482C12.2688 16.0742 10.9538 15.3736 9.85034 14.402C9.62473 14.2034 9.4155 13.9885 9.20194 13.7759C8.31288 12.8908 7.63982 11.9364 7.23169 11.0336C7.03043 10.5884 6.90299 10.1116 6.90098 9.62098C6.89729 9.01405 7.09599 8.4232 7.46569 7.94186C7.53857 7.84697 7.60774 7.74855 7.72709 7.63586C7.85348 7.51651 7.93392 7.45244 8.02057 7.40811C8.13607 7.34902 8.26293 7.31742 8.39232 7.30833Z"></path></svg>

        +234{{ ltrim($social_settings->whatsapp_customer_support,'0') }}
      </a>
     
    </div>
   </div>
   <div class="hr m-top-10px" vitecss-type="solid"></div>
   <span class="text-align-center opacity-07">
    &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
   </span>
  
  </footer>
  
 
  {{-- yield js --}}
    @yield('js')
</body>
</html>