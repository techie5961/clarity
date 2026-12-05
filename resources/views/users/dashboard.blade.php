@extends('layout.users.app')
@section('title')
    Dashboard
@endsection
@section('css')
    <style class="css">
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
@endsection
@section('main')
    <section x-data="{ 
        ShowBalance : $persist(true),
        Popup  : true
     }" x-init="
     document.body.classList.add('overflow-hidden');
     $watch('Popup', (value) => {
        if(value){
     document.body.classList.add('overflow-hidden');
            
        }else{
     document.body.classList.remove('overflow-hidden');

        }
     })
     " class="w-full column g-10px">
     {{-- popup --}}
     <section x-show="Popup" class="pos-fixed inset-0 z-index-4000 bg-black-transparent backdrop-blur-10px column align-center justify-center p-20px">
        <div x-on:click.outside="Popup = false" class="overflow-hidden br-15px bg-light column g-10px">
            <div style="background:linear-gradient(to bottom,var(--primary),transparent)" class="column align-center g-10px p-40px w-full">
                <img src="{{ asset('banners/IMG_5538.png') }}" alt="" class="w-half">
            </div>
            <div class="w-full p-20px column align-center text-align-center g-10px">
                <div class="w-fit font-weight-800 row align-center g-5px uppercase br-1000px p-10px p-x-20px bg-primary-01 c-primary">
                   <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48">
  <g fill="currentColor"><path d="M38 2H32.331C32.1876 2.56901 32.0839 3.14998 31.8128 3.67477C31.6091 4.06931 31.2555 4.61933 30.6714 5.17784C29.5349 6.26478 27.3788 7.52381 23.3393 7.52381H14.5L14.5 28.4762H23.3393C27.3788 28.4762 29.5349 29.7352 30.6714 30.8222C31.2555 31.3807 31.6091 31.9307 31.8128 32.3252C32.0858 32.8538 32.1868 33.4275 32.331 34H38V2Z" fill="currentColor"></path> <path d="M11.5 28.2901L11.5 7.70993C6.65898 8.63407 3 12.8897 3 18C3 23.1103 6.65898 27.3659 11.5 28.2901Z" fill="currentColor"></path> <path fill-rule="evenodd" clip-rule="evenodd" d="M41 13C43.7613 13 46 15.2387 46 18C46 20.7613 43.7613 23 41 23V13Z" fill="currentColor"></path> <path d="M13.2793 31.5L17.5381 44.2768C17.9802 45.605 19.2221 46.5 20.6215 46.5H23.3785C25.5967 46.5 27.1638 44.327 26.4616 42.2225L22.8874 31.5H13.2793Z" fill="currentColor"></path></g>
</svg>
                    OFFICIAL CHANNELS
                </div>
                <strong class="font-size-1rem font-weight-900">Join our official channels</strong>
                <span class="opacity-07">Get payout updates, new task alert and interact with other users. tap below to join.</span>
            <button x-on:click="window.open('{{ $social_settings->whatsapp_community }}')" class="w-full row align-center justify-center g-5px bg-whatsapp br-10px p-10px c-white no-select pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32">
  <g fill="currentColor">
    <path d="M25.873,6.069c-2.619-2.623-6.103-4.067-9.814-4.069C8.411,2,2.186,8.224,2.184,15.874c-.001,2.446,.638,4.833,1.852,6.936l-1.969,7.19,7.355-1.929c2.026,1.106,4.308,1.688,6.63,1.689h.006c7.647,0,13.872-6.224,13.874-13.874,.001-3.708-1.44-7.193-4.06-9.815h0Zm-9.814,21.347h-.005c-2.069,0-4.099-.557-5.87-1.607l-.421-.25-4.365,1.145,1.165-4.256-.274-.436c-1.154-1.836-1.764-3.958-1.763-6.137,.003-6.358,5.176-11.531,11.537-11.531,3.08,.001,5.975,1.202,8.153,3.382,2.177,2.179,3.376,5.077,3.374,8.158-.003,6.359-5.176,11.532-11.532,11.532h0Zm6.325-8.636c-.347-.174-2.051-1.012-2.369-1.128-.318-.116-.549-.174-.78,.174-.231,.347-.895,1.128-1.098,1.359-.202,.232-.405,.26-.751,.086-.347-.174-1.464-.54-2.788-1.72-1.03-.919-1.726-2.054-1.929-2.402-.202-.347-.021-.535,.152-.707,.156-.156,.347-.405,.52-.607,.174-.202,.231-.347,.347-.578,.116-.232,.058-.434-.029-.607-.087-.174-.78-1.88-1.069-2.574-.281-.676-.567-.584-.78-.595-.202-.01-.433-.012-.665-.012s-.607,.086-.925,.434c-.318,.347-1.213,1.186-1.213,2.892s1.242,3.355,1.416,3.587c.174,.232,2.445,3.733,5.922,5.235,.827,.357,1.473,.571,1.977,.73,.83,.264,1.586,.227,2.183,.138,.666-.1,2.051-.839,2.34-1.649,.289-.81,.289-1.504,.202-1.649s-.318-.232-.665-.405h0Z" fill-rule="evenodd"></path>
  </g>
</svg>
                Join our WhatsApp group
            </button>
             <button x-on:click="window.open('{{ $social_settings->telegram_community }}')" class="w-full row align-center g-5px justify-center bg-telegram br-10px p-10px c-white no-select pointer">
               <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32">
  <g fill="currentColor">
    <path d="M16,2c-7.732,0-14,6.268-14,14s6.268,14,14,14,14-6.268,14-14S23.732,2,16,2Zm6.489,9.521c-.211,2.214-1.122,7.586-1.586,10.065-.196,1.049-.583,1.401-.957,1.435-.813,.075-1.43-.537-2.218-1.053-1.232-.808-1.928-1.311-3.124-2.099-1.382-.911-.486-1.412,.302-2.23,.206-.214,3.788-3.472,3.858-3.768,.009-.037,.017-.175-.065-.248-.082-.073-.203-.048-.29-.028-.124,.028-2.092,1.329-5.905,3.903-.559,.384-1.065,.571-1.518,.561-.5-.011-1.461-.283-2.176-.515-.877-.285-1.574-.436-1.513-.92,.032-.252,.379-.51,1.042-.773,4.081-1.778,6.803-2.95,8.164-3.517,3.888-1.617,4.696-1.898,5.222-1.907,.116-.002,.375,.027,.543,.163,.142,.115,.181,.27,.199,.379,.019,.109,.042,.357,.023,.551Z" fill-rule="evenodd"></path>
  </g>
</svg>
                Join our Telegram channel
            </button>
            <button x-on:click="Popup = false" class="w-full row align-center g-5px justify-center bg-primary-01 br-10px p-10px c-primary no-select pointer">
              
               Maybe Later
            </button>
            </div>
        </div>
     </section>
       @if (!Auth::guard('users')->user()->package && ($free_settings->upgrade ?? 'off') == 'on')
            <div style="background:rgba(255, 183, 0, 0.2);color:rgb(121, 90, 12);" class="w-full br-10px p-15px">
            <span class="font-weight-700">Activate your account</span>
            <span>to unlock tasks and withdrawals</span>
            <div x-on:click="Vitecss.navigate('{{ url('users/activate') }}')" style="background:linear-gradient(to right,var(--primary),var(--primary-light));color:var(--primary-text);" class="br-10px pc-pointer no-select row w-fit p-10px align-center g-5px">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor"><path d="M12 12V14" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M12 12V14" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M12 12V14" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M12 12V14" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M8.5 12H8H16V14" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M8.5 12H8H16V14" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M8.5 12H8H16V14" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M8.5 12H8H16V14" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M4.5 15.5C6.433 15.5 8 13.933 8 12C8 10.067 6.433 8.5 4.5 8.5C2.567 8.5 1 10.067 1 12C1 13.933 2.567 15.5 4.5 15.5Z" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M4.5 15.5C6.433 15.5 8 13.933 8 12C8 10.067 6.433 8.5 4.5 8.5C2.567 8.5 1 10.067 1 12C1 13.933 2.567 15.5 4.5 15.5Z" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M4.5 15.5C6.433 15.5 8 13.933 8 12C8 10.067 6.433 8.5 4.5 8.5C2.567 8.5 1 10.067 1 12C1 13.933 2.567 15.5 4.5 15.5Z" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M4.5 15.5C6.433 15.5 8 13.933 8 12C8 10.067 6.433 8.5 4.5 8.5C2.567 8.5 1 10.067 1 12C1 13.933 2.567 15.5 4.5 15.5Z" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M12.001 1C18.0757 1.00048 23.001 5.92516 23.001 12C23.001 18.0748 18.0757 22.9995 12.001 23C8.27872 23 4.98917 21.1493 3 18.3232C3.48171 18.4371 3.9835 18.5 4.5 18.5C4.89823 18.5 5.28756 18.4612 5.66602 18.3926C7.29311 20.0051 9.53121 21 12.001 21C16.9711 20.9995 21.001 16.9703 21.001 12C21.001 7.02973 16.9711 3.00048 12.001 3C9.53145 3 7.29307 3.99419 5.66602 5.60645C5.28761 5.53788 4.89817 5.5 4.5 5.5C3.98358 5.5 3.48165 5.56198 3 5.67578C4.98921 2.8501 8.279 1 12.001 1Z" fill="currentColor" data-stroke="none" stroke="none"></path></g>
</svg>
                <span>Activate Now</span>
            </div>
        </div>
       @endif
        <div style="background:linear-gradient(to bottom right,var(--primary),var(--primary-light));color:var(--primary-text)" class="w-full br-15px p-15px column g-10px">
           <div class="column g-5px">
             <small>Total Balance</small>
            <div class="row align-center space-between g-10px">
            <strong class="font-size-1-7rem font-weight-800 ws-nowrap text-overflow-ellipsis">
                <span x-show="ShowBalance">
                {{ Auth::guard('users')->user()->currency }}<span style="font-family:BBH">{{ number_format(Auth::guard('users')->user()->main_balance + Auth::guard('users')->user()->deposit_balance + Auth::guard('users')->user()->affiliate_balance) }}</span><span style="font-family:BBh;font-size:1rem">.{{ explode('.',number_format(Auth::guard('users')->user()->main_balance + Auth::guard('users')->user()->deposit_balance + Auth::guard('users')->user()->affiliate_balance,2))[1] }}</span>
                </span>
                <span x-show="!ShowBalance">&bull;&bull;&bull;&bull;&bull;&bull;</span>
            </strong>
                <div x-on:click="ShowBalance = !ShowBalance" style="background:rgba(255,255,255,0.2)" class="h-40px no-shrink bg-white-light column align-center justify-center w-40px circle">
<svg x-show="ShowBalance" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m23.775,11.565c-.169-.35-4.225-8.565-11.775-8.565S.394,11.215.225,11.565l-.21.435.21.435c.169.35,4.224,8.565,11.775,8.565s11.606-8.215,11.775-8.565l.21-.435-.21-.435Zm-11.775,4.435c-2.206,0-4-1.794-4-4s1.794-4,4-4,4,1.794,4,4-1.794,4-4,4Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
<svg x-show="!ShowBalance" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32">
  <g fill="currentColor">
    <path d="m7.588,24.412l4.169-4.169c-1.086-1.086-1.757-2.586-1.757-4.243,0-3.314,2.686-6,6-6,1.657,0,3.157.672,4.243,1.757l4.169-4.169c-2.177-1.489-4.951-2.588-8.412-2.588C5.444,5,1.245,15.195,1.071,15.628l-.148.372.148.372c.117.291,2.056,4.989,6.517,8.041Z" stroke-width="0" fill="currentColor"></path>
    <path d="m26.734,9.509l-4.943,4.943c.132.495.209,1.012.209,1.549,0,3.314-2.686,6-6,6-.536,0-1.054-.077-1.549-.209l-4.111,4.111c1.639.674,3.516,1.099,5.659,1.099,10.556,0,14.755-10.195,14.929-10.628l.148-.372-.148-.372c-.094-.235-1.371-3.33-4.195-6.12Z" stroke-width="0" fill="currentColor"></path>
    <rect x="-4.799" y="15" width="41.598" height="2" transform="translate(-6.627 16) rotate(-45)" fill="currentColor" stroke-width="0"></rect>
  </g>
</svg>
                </div>
            </div>
           </div>
           {{-- new row --}}
           <div class="row w-full align-center g-10px space-between">
            {{-- new --}}
            <div style="background: rgba(255,255,255,0.2);max-width:calc(100%/3)" class="column w-full br-10px g-5px p-10px">
                <small>{{ $balances->where('key','main_balance')->first()->name }}</small>
                <strong class="ws-nowrap text-overflow-ellipsis font-size-1rem">
                    <span x-show="ShowBalance">
                    {{ Auth::guard('users')->user()->currency }}<span style="font-family:BBH">{{ number_format(Auth::guard('users')->user()->main_balance) }}</span><span style="font-family:BBH;font-size:0.6rem">.{{ explode('.',number_format(Auth::guard('users')->user()->main_balance,2))[1] }}</span>

                    </span>
                    <span x-show="!ShowBalance">&bull;&bull;&bull;&bull;</span>
                </strong>
            </div>
             {{-- new --}}
            <div style="background: rgba(255,255,255,0.2);max-width:calc(100%/3)" class="column w-full br-10px g-5px p-10px">
                <small>{{ $balances->where('key','deposit_balance')->first()->name }}</small>
                <strong class="ws-nowrap text-overflow-ellipsis font-size-1rem">
                    <span x-show="ShowBalance">
                    {{ Auth::guard('users')->user()->currency }}<span style="font-family:BBH">{{ number_format(Auth::guard('users')->user()->deposit_balance) }}</span><span style="font-family:BBH;font-size:0.6rem">.{{ explode('.',number_format(Auth::guard('users')->user()->deposit_balance,2))[1] }}</span>
               
                    </span>
                    <span x-show="!ShowBalance">&bull;&bull;&bull;&bull;</span>
                </strong>
            </div>
             {{-- new --}}
            <div style="background: rgba(255,255,255,0.2);max-width:calc(100%/3)" class="column w-full br-10px g-5px p-10px">
                <small>{{ $balances->where('key','affiliate_balance')->first()->name }}</small>
                <strong class="ws-nowrap text-overflow-ellipsis font-size-1rem">
                   <span x-show="ShowBalance">
                    {{ Auth::guard('users')->user()->currency }}<span style="font-family:BBH">{{ number_format(Auth::guard('users')->user()->affiliate_balance) }}</span><span style="font-family:BBH;font-size:0.6rem">.{{ explode('.',number_format(Auth::guard('users')->user()->affiliate_balance,2))[1] }}</span>
                  </span>
                    <span x-show="!ShowBalance">&bull;&bull;&bull;&bull;</span>
                </strong>
            </div>
           </div>
        </div>
        {{-- new element --}}
        <div style="box-shadow:none;border:1px solid var(--rgt-01)" class="w-full box-shadow bg-light br-10px p-15px row align-center space-between g-10px">
          {{-- new --}}
          <div style="max-width:calc(100%/30%)" class="column overflow-hidden w-full g-5px">
                <small class="opacity-07">Total earned</small>
                <strong class="font-weight-800 ws-nowrap text-overflow-ellipsis">{{ Auth::guard('users')->user()->currency.number_format($total_earned,2) }}</strong>
            </div>
            {{-- new --}}
             <div style="max-width:calc(100%/30%)" class="column overflow-hidden w-full g-5px">
                <small class="opacity-07">Total withdrawn</small>
                <strong class="font-weight-800 ws-nowrap text-overflow-ellipsis">{{ Auth::guard('users')->user()->currency.number_format($total_withdrawn,2) }}</strong>
            </div>
            {{-- new --}}
            <div x-on:click="Vitecss.navigate('{{ url('users/transactions') }}')" class="br-10px pc-pointer ws-nowrap p-10px font-size-07rem no-select row align-center g-5px border-width-1px border-style-solid border-color-rgt-01">
              <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 18 18">
  <g fill="currentColor">
    <polyline points="10.25 12.75 12.75 15.25 15.25 12.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></polyline>
    <line x1="12.75" y1="15.25" x2="12.75" y2="6.25" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
    <line x1="2.75" y1="9.75" x2="9.25" y2="9.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
    <line x1="2.75" y1="6.25" x2="9.25" y2="6.25" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
    <line x1="2.75" y1="2.75" x2="12.75" y2="2.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
  </g>
</svg>
                History
            </div>
        </div>
        {{-- new element/quick actions --}}
        <span style="font-family:BBH;" class="m-top-10px">Quick Actions</span>
        <div style="grid-template-columns: repeat(auto-fit,minmax(min(25%,300px),1fr))" class="w-full grid place-center g-10px">
            {{-- new --}}
            @php
                $url = url('users/tasks')
            @endphp
            <div style="box-shadow:none;border:1px solid var(--rgt-01)" x-on:click="Vitecss.navigate('{{ $url }}')" class="column pc-pointer align-center box-shadow bg-light w-full br-10px p-15px g-5px">
                <div class="br-10px bg-primary-01 column align-center justify-center h-40px w-40px c-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M2.5,11.661c.259-.921,1.152-1.425,2.116-1.411,.965,.014,1.872,.446,1.929,1.411s-.965,1.612-2.023,2.044c-1.058,.432-1.936,.835-2.023,2.044H6.548" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
    <line x1="9.5" y1="5.25" x2="16.25" y2="5.25" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
    <line x1="9.5" y1="12.75" x2="16.25" y2="12.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
    <path d="M4.75,7.5V2s-.63,1.108-1.967,1.364" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
  </g>
</svg>
                </div>
                <span class="font-weight-700">Tasks</span>
                <small class="opacity-07">Earn more</small>
            </div>
              {{-- new --}}
            @php
                $url = url('users/invite')
            @endphp
            <div style="box-shadow:none;border:1px solid var(--rgt-01)" x-on:click="Vitecss.navigate('{{ $url }}')" class="column pc-pointer align-center box-shadow bg-light w-full br-10px p-15px g-5px">
                <div class="br-10px bg-primary-01 column align-center justify-center h-40px w-40px c-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="CurrentColor" height="18" width="18"><path d="M128,76a44,44,0,1,1-44,44A44,44,0,0,1,128,76Zm48-12h16V80a8,8,0,0,0,16,0V64h16a8,8,0,0,0,0-16H208V32a8,8,0,0,0-16,0V48H176a8,8,0,0,0,0,16Zm45.35,40.11a8,8,0,0,0-6.57,9.21A88.85,88.85,0,0,1,216,128a87.62,87.62,0,0,1-22.24,58.41A79.86,79.86,0,0,0,172,165.1a4,4,0,0,0-4.84.32,59.81,59.81,0,0,1-78.27,0A4,4,0,0,0,84,165.1a79.71,79.71,0,0,0-21.79,21.31A88,88,0,0,1,128,40a88.76,88.76,0,0,1,14.68,1.22,8,8,0,0,0,2.64-15.78,103.92,103.92,0,1,0,85.24,85.24A8,8,0,0,0,221.35,104.11Z"></path></svg>

                </div>
                <span class="font-weight-700">Invite</span>
                <small class="opacity-07">Earn rewards</small>
            </div>

             {{-- new --}}
            @php
                $url = url('users/withdraw')
            @endphp
            <div style="box-shadow:none;border:1px solid var(--rgt-01)" x-on:click="Vitecss.navigate('{{ $url }}')" class="column pc-pointer align-center box-shadow bg-light w-full br-10px p-15px g-5px">
                <div class="br-10px bg-primary-01 column align-center justify-center h-40px w-40px c-primary">
                 <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m18,9h-5v8h-2v-8h-5c-1.6543,0-3,1.3457-3,3v8c0,1.6543,1.3457,3,3,3h12c1.6543,0,3-1.3457,3-3v-8c0-1.6543-1.3457-3-3-3Z" stroke-width="0" fill="currentColor"></path>
    <polygon points="11 3.9141 11 9 13 9 13 3.9141 16 6.9141 17.4141 5.5 12 .0859 6.5859 5.5 8 6.9141 11 3.9141" fill="currentColor" stroke-width="0"></polygon>
  </g>
</svg>

                </div>
                <span class="font-weight-700">Withdraw</span>
                <small class="opacity-07">Cash out</small>
            </div>

             {{-- new --}}
            @php
                $url = url('users/deposit')
            @endphp
            <div style="box-shadow:none;border:1px solid var(--rgt-01)" x-on:click="Vitecss.navigate('{{ $url }}')" class="column pc-pointer align-center box-shadow bg-light w-full br-10px p-15px g-5px">
                <div class="br-10px bg-primary-01 column align-center justify-center h-40px w-40px c-primary">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m19,2H5c-1.654,0-3,1.346-3,3v14c0,1.654,1.346,3,3,3h14c1.654,0,3-1.346,3-3V5c0-1.654-1.346-3-3-3Zm-2,11h-4v4h-2v-4h-4v-2h4v-4h2v4h4v2Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
                </div>
                <span class="font-weight-700">Fund</span>
                <small class="opacity-07">Deposit</small>
            </div>

             {{-- new --}}
            @php
                $url = url('users/vtu/airtime')
            @endphp
            <div style="box-shadow:none;border:1px solid var(--rgt-01)" x-on:click="Vitecss.navigate('{{ $url }}')" class="column pc-pointer align-center box-shadow bg-light w-full br-10px p-15px g-5px">
                <div class="br-10px bg-primary-01 column align-center justify-center h-40px w-40px c-primary">
                 <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="18" width="18"><path d="M6 2H18C18.5523 2 19 2.44772 19 3V21C19 21.5523 18.5523 22 18 22H6C5.44772 22 5 21.5523 5 21V3C5 2.44772 5.44772 2 6 2ZM12 17C11.4477 17 11 17.4477 11 18C11 18.5523 11.4477 19 12 19C12.5523 19 13 18.5523 13 18C13 17.4477 12.5523 17 12 17Z"></path></svg>

                </div>
                <span class="font-weight-700">Airtime</span>
                <small class="opacity-07">Top up</small>
            </div>

             {{-- new --}}
            @php
                $url = url('users/vtu/data')
            @endphp
            <div style="box-shadow:none;border:1px solid var(--rgt-01)" x-on:click="Vitecss.navigate('{{ $url }}')" class="column pc-pointer align-center box-shadow bg-light w-full br-10px p-15px g-5px">
                <div class="br-10px bg-primary-01 column align-center justify-center h-40px w-40px c-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M10.061,14.47c-.192,0-.384-.073-.531-.22-.282-.283-.777-.283-1.06,0-.293,.293-.768,.292-1.061,0-.293-.293-.293-.768,0-1.061,.85-.85,2.333-.85,3.183,0,.292,.293,.292,.768,0,1.061-.146,.146-.338,.219-.53,.219Z" fill="currentColor"></path>
    <path d="M12.182,12.348c-.192,0-.384-.073-.53-.22-1.462-1.462-3.842-1.462-5.304,0-.293,.293-.768,.293-1.061,0s-.293-.768,0-1.061c2.047-2.047,5.378-2.047,7.425,0,.293,.293,.293,.768,0,1.061-.146,.146-.338,.22-.53,.22Z" fill="currentColor"></path>
    <path d="M14.303,10.227c-.192,0-.384-.073-.53-.22-2.632-2.632-6.914-2.632-9.546,0-.293,.293-.768,.293-1.061,0s-.293-.768,0-1.061c3.217-3.217,8.45-3.217,11.667,0,.293,.293,.293,.768,0,1.061-.146,.146-.338,.22-.53,.22Z" fill="currentColor"></path>
    <path d="M16.425,8.105c-.192,0-.384-.073-.53-.22-3.802-3.801-9.987-3.801-13.789,0-.293,.293-.768,.293-1.061,0s-.293-.768,0-1.061c4.387-4.386,11.523-4.386,15.91,0,.293,.293,.293,.768,0,1.061-.146,.146-.338,.22-.53,.22Z" fill="currentColor"></path>
  </g>
</svg>
                </div>
                <span class="font-weight-700">Data</span>
                <small class="opacity-07">Buy</small>
            </div>
            
        </div>
        {{-- new element --}}
        <div x-on:click="Vitecss.navigate('{{ url('users/gift/code') }}')" style="background: radial-gradient(circle at 0% 0%,var(--primary),var(--primary-dark));color:var(--primary-text)" class="w-full pc-pointer no-select br-10px p-15px row align-center g-10px space-between">
           {{-- new --}}
            <div style="background:rgba(255,255,255,0.2);color:white;" class="h-50px circle w-50px column align-center justify-center no-shrink">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m4.098,7h15.789c.657-.635,1.08-1.523,1.112-2.531-.064-1.974-1.73-3.506-3.666-3.467-2.737,0-4.405,1.902-5.332,3.516-.924-1.615-2.584-3.516-5.303-3.516-1.978-.066-3.633,1.493-3.697,3.467l-.002.033.002.033c.032.971.45,1.84,1.097,2.466Zm13.266-3.999c.907-.04,1.607.66,1.637,1.468-.029.873-.73,1.552-1.637,1.533h-3.887c.626-1.259,1.859-3,3.887-3.001Zm-10.697,0c2.008,0,3.233,1.742,3.857,3h-3.889c-.899.031-1.589-.643-1.635-1.5.046-.858.82-1.524,1.666-1.5Z" fill="currentColor" stroke-width="0"></path>
    <rect x="1" y="6.001" width="22" height="2" stroke-width="0" fill="currentColor"></rect>
    <path d="m13,10v12h5c1.654,0,3-1.346,3-3v-9h-8Z" stroke-width="0" fill="currentColor"></path>
    <path d="m11,10H3v9c0,1.654,1.346,3,3,3h5v-12Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
            </div>
            {{-- new --}}
            <div class="column m-right-auto g-5px">
                <strong style="font-family:BBH" class="">Have a Gift Code?</strong>
                <span class="opacity-08">Tap here to redeem gift code & get instant rewards. <span class="c-primary-lighter">Need a code? Check our official communities on Whatsapp & Telegram.</span></span>
          
            </div>
            {{-- new --}}
             <i>
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M6.5 2.75L12.75 9L6.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path>
  </g>
</svg>
           </i>
        </div>
        {{-- new element --}}
      <div x-init="
      
      const swiper = new Swiper('.features-container',{
                                slidesPerView : 1,
                                spaceBetween : 10,
                                loop : true,
                                autoplay : {
                                    delay : 3000,
                                    disableOnInteraction : false
                                },
                                pagination : {
                                    el : '.banner-pagination'
                                }
                          });
      " class="w-full features-container swiper row align-center">
        <div class="swiper-wrapper">
              {{-- new --}}
        <div style="background:linear-gradient(to bottom right,var(--primary),var(--primary-light));color:var(--primary-text)" class="w-full swiper-slide min-w-full column g-10px br-10px p-15px">
         <strong style="font-family:BBH" class="font-size-1rem">Welcome to {{ config('app.name') }}</strong>
            <span>Complete tasks, earn rewards, invite friends and run ads &mdash; all in one platform.</span>
            <div x-on:click="Vitecss.navigate('{{ url('users/tasks') }}')" style="background:var(--primary-text)" class="w-fit pc-pointer font-weight-700 br-10px p-10px bg-primary-text c-primary">
                Explore Tasks
            </div>
        </div>
         {{-- new --}}
        <div style="background:linear-gradient(to bottom right,var(--primary),var(--primary-light));color:var(--primary-text)" class="w-full swiper-slide min-w-full column g-10px br-10px p-15px">
         <strong style="font-family:BBH" class="font-size-1rem">Invite & Earn</strong>
            <span>Earn awesome rewards for every friend you invite once they activate. Withdrawable straight into your bank account.</span>
            <div x-on:click="Vitecss.navigate('{{ url('users/invite') }}')" style="background:var(--primary-text)" class="w-fit pc-pointer font-weight-700 br-10px p-10px bg-primary-text c-primary">
                View Referrals
            </div>
        </div>
         {{-- new --}}
        <div style="background:linear-gradient(to bottom right,var(--primary),var(--primary-light));color:var(--primary-text)" class="w-full swiper-slide min-w-full column g-10px br-10px p-15px">
         <strong style="font-family:BBH" class="font-size-1rem">Buy Data & Airtime</strong>
            <span>Top up your line straight from your wallet at excellent rates</span>
            <div x-on:click="Vitecss.navigate('{{ url('users/vtu/airtime') }}')" style="background:var(--primary-text)" class="w-fit pc-pointer font-weight-700 br-10px p-10px bg-primary-text c-primary">
                Top-up Now
            </div>
        </div>
        </div>
        <div class="swiper-pagination banner-pagination"></div>
      </div>
    </section>
@endsection