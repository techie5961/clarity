@extends('layout.users.app')
@section('title')
    Invite
@endsection
@section('main')
    <section x-data="{ 
        Copied : false
     }" x-init="
     $watch('Copied', (value) => {
        if(value){
            setTimeout(() => {
                Copied = false;
            }, 2000);
        }
     })
     " class="w-full column g-10px">
{{-- copied --}}
<div x-show="Copied" x-transition:enter-start="fade-enter" x-transition:enter-end="fade-enter-end" x-transition:leave-start="fade-leave" x-transition:leave-end="fade-leave-end" x-bind:style="{
    bottom : document.querySelector('footer').getBoundingClientRect().height + 20 + 'px'
}" style="left:50%;transform:translatex(-50%);" class="pos-absolute p-10px br-1000px z-index-4000 no-select transition-all bg-rgt-10 c-rgb-10 bottom-20px">
Copied to clipboard
</div>
        {{-- new element --}}
        <div style="background:linear-gradient(to bottom right,var(--primary),var(--primary-light));color:var(--primary-text)" class="w-full column p-15px br-15px">
            <span>TOTAL AFFILIATE EARNINGS</span>
            <strong class="font-size-1-3rem">&#8358;<span style="font-family:BBH;">{{ number_format($total_affiliate_earnings) }}</span><span style="font-family:BBH;font-size:0.8rem">.{{ explode('.',number_format($total_affiliate_earnings,2))[1] }}</span></strong>
       <div style="background:rgba(255,255,255,0.2)" class="w-full m-top-20px p-10px br-10px row align-center space-between">
        <span class="row align-center g-2px">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m4.098,7h15.789c.657-.635,1.08-1.523,1.112-2.531-.064-1.974-1.73-3.506-3.666-3.467-2.737,0-4.405,1.902-5.332,3.516-.924-1.615-2.584-3.516-5.303-3.516-1.978-.066-3.633,1.493-3.697,3.467l-.002.033.002.033c.032.971.45,1.84,1.097,2.466Zm13.266-3.999c.907-.04,1.607.66,1.637,1.468-.029.873-.73,1.552-1.637,1.533h-3.887c.626-1.259,1.859-3,3.887-3.001Zm-10.697,0c2.008,0,3.233,1.742,3.857,3h-3.889c-.899.031-1.589-.643-1.635-1.5.046-.858.82-1.524,1.666-1.5Z" fill="currentColor" stroke-width="0"></path>
    <rect x="1" y="6.001" width="22" height="2" stroke-width="0" fill="currentColor"></rect>
    <path d="m13,10v12h5c1.654,0,3-1.346,3-3v-9h-8Z" stroke-width="0" fill="currentColor"></path>
    <path d="m11,10H3v9c0,1.654,1.346,3,3,3h5v-12Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
            Referral Bonus</span>
        <span>After activation</span>
       </div>
        </div>

        {{-- new element --}}
        <div class="w-full bg-light br-15px p-15px column g-10px box-shadow">
            <span class="font-weight-800 font-size-1rem">Your Invitation Link</span>
            <span class="uppercase m-top-10px font-size-07rem opacity-07">YOUR REFERRAL CODE</span>
            <div class="w-full space-between row align-center g-10px p-15px br-10px border-width-1px border-style-dashed border-color-primary bg-primary-01">
                <span class="overflow-hidden text-overflow-ellipsis ws-nowrap" style="font-family:BBH">{{ Auth::guard('users')->user()->uniqid }}</span>
                <button x-on:click="
                copy('{{ Auth::guard('users')->user()->uniqid }}',function(){
                   Copied = true;
                });
                " class="bg-light ws-nowrap row align-center g-5px no-select c-text font-size-07rem border-width-1px border-style-solid border-color-rgt-01 br-10px p-y-5px p-10px">
                   <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 20 20">
  <g fill="currentColor">
    <path d="m13,7h2c1.105,0,2,.895,2,2v6c0,1.105-.895,2-2,2h-6c-1.105,0-2-.895-2-2v-2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
    <rect x="3" y="3" width="10" height="10" rx="2" ry="2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></rect>
  </g>
</svg>
                    Copy Code
                </button>

            </div>
            {{-- new element --}}
            <span class="uppercase m-top-10px font-size-07rem opacity-07">DIRECT LINK</span>
            <div class="w-full row align-center space-between g-10px p-15px br-10px bg-rgt-005 br-10px border-width-1px border-style-solid border-color-rgt-02">
                <span style="font-family:monospace;font-size:0.7rem;font-weight:900;" class="ws-nowrap text-overflow-ellipsis">{{ asset('register?ref='.Auth::guard('users')->user()->uniqid.'') }}</span>
            <button x-on:click="
                copy('{{ asset('register?ref='.Auth::guard('users')->user()->uniqid.'') }}',function(){
                   Copied = true;
                });
                " class="bg-primary ws-nowrap row align-center g-5px no-select primary-text font-size-07rem border-none br-10px p-y-5px p-10px">
                   <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 20 20">
  <g fill="currentColor">
    <path d="m13,7h2c1.105,0,2,.895,2,2v6c0,1.105-.895,2-2,2h-6c-1.105,0-2-.895-2-2v-2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
    <rect x="3" y="3" width="10" height="10" rx="2" ry="2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></rect>
  </g>
</svg>
                    Copy Link
                </button>
            </div>
            <div class="row align-center g-10px space-between w-full">
                <button x-on:click="
                window.open('https://wa.me?text=' + encodeURIComponent('I earn on {{ config('app.name') }} — Join via my link : {{ asset('register?ref='.Auth::guard('users')->user()->uniqid.'') }}'))
                " class="btn-whatsapp w-full row g-5px align-center justify-center p-10px br-10px">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 32 32">
  <g fill="currentColor">
    <path d="M25.873,6.069c-2.619-2.623-6.103-4.067-9.814-4.069C8.411,2,2.186,8.224,2.184,15.874c-.001,2.446,.638,4.833,1.852,6.936l-1.969,7.19,7.355-1.929c2.026,1.106,4.308,1.688,6.63,1.689h.006c7.647,0,13.872-6.224,13.874-13.874,.001-3.708-1.44-7.193-4.06-9.815h0Zm-9.814,21.347h-.005c-2.069,0-4.099-.557-5.87-1.607l-.421-.25-4.365,1.145,1.165-4.256-.274-.436c-1.154-1.836-1.764-3.958-1.763-6.137,.003-6.358,5.176-11.531,11.537-11.531,3.08,.001,5.975,1.202,8.153,3.382,2.177,2.179,3.376,5.077,3.374,8.158-.003,6.359-5.176,11.532-11.532,11.532h0Zm6.325-8.636c-.347-.174-2.051-1.012-2.369-1.128-.318-.116-.549-.174-.78,.174-.231,.347-.895,1.128-1.098,1.359-.202,.232-.405,.26-.751,.086-.347-.174-1.464-.54-2.788-1.72-1.03-.919-1.726-2.054-1.929-2.402-.202-.347-.021-.535,.152-.707,.156-.156,.347-.405,.52-.607,.174-.202,.231-.347,.347-.578,.116-.232,.058-.434-.029-.607-.087-.174-.78-1.88-1.069-2.574-.281-.676-.567-.584-.78-.595-.202-.01-.433-.012-.665-.012s-.607,.086-.925,.434c-.318,.347-1.213,1.186-1.213,2.892s1.242,3.355,1.416,3.587c.174,.232,2.445,3.733,5.922,5.235,.827,.357,1.473,.571,1.977,.73,.83,.264,1.586,.227,2.183,.138,.666-.1,2.051-.839,2.34-1.649,.289-.81,.289-1.504,.202-1.649s-.318-.232-.665-.405h0Z" fill-rule="evenodd"></path>
  </g>
</svg>
                    Whatsapp
                </button>
                 <button x-on:click="
                window.open('https://t.me/share/url?url=' + encodeURIComponent('{{ asset('register?ref='.Auth::guard('users')->user()->uniqid.'') }}'))
                " class="btn-telegram w-full row g-5px align-center justify-center p-10px br-10px">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 32 32">
  <g fill="currentColor">
    <path d="M25.873,6.069c-2.619-2.623-6.103-4.067-9.814-4.069C8.411,2,2.186,8.224,2.184,15.874c-.001,2.446,.638,4.833,1.852,6.936l-1.969,7.19,7.355-1.929c2.026,1.106,4.308,1.688,6.63,1.689h.006c7.647,0,13.872-6.224,13.874-13.874,.001-3.708-1.44-7.193-4.06-9.815h0Zm-9.814,21.347h-.005c-2.069,0-4.099-.557-5.87-1.607l-.421-.25-4.365,1.145,1.165-4.256-.274-.436c-1.154-1.836-1.764-3.958-1.763-6.137,.003-6.358,5.176-11.531,11.537-11.531,3.08,.001,5.975,1.202,8.153,3.382,2.177,2.179,3.376,5.077,3.374,8.158-.003,6.359-5.176,11.532-11.532,11.532h0Zm6.325-8.636c-.347-.174-2.051-1.012-2.369-1.128-.318-.116-.549-.174-.78,.174-.231,.347-.895,1.128-1.098,1.359-.202,.232-.405,.26-.751,.086-.347-.174-1.464-.54-2.788-1.72-1.03-.919-1.726-2.054-1.929-2.402-.202-.347-.021-.535,.152-.707,.156-.156,.347-.405,.52-.607,.174-.202,.231-.347,.347-.578,.116-.232,.058-.434-.029-.607-.087-.174-.78-1.88-1.069-2.574-.281-.676-.567-.584-.78-.595-.202-.01-.433-.012-.665-.012s-.607,.086-.925,.434c-.318,.347-1.213,1.186-1.213,2.892s1.242,3.355,1.416,3.587c.174,.232,2.445,3.733,5.922,5.235,.827,.357,1.473,.571,1.977,.73,.83,.264,1.586,.227,2.183,.138,.666-.1,2.051-.839,2.34-1.649,.289-.81,.289-1.504,.202-1.649s-.318-.232-.665-.405h0Z" fill-rule="evenodd"></path>
  </g>
</svg>
                    Telegram
                </button>
            </div>

            <small class="opacity-07 text-align-center w-full row">
                Note: Bonus is credited automatically once your referred user activates their account
            </small>


        </div>
        {{-- new element --}}
        <div class="w-full bg-light br-10px box-shadow row align-center p-15px g-10px space-between">
            <div class="column align-center w-full g-5px">
                <span class="uppercase font-size-07 opacity-07">TOTAL INVITED</span>
                <span class="font-weight-800">{{ number_format($total_invited ?? 0) }}</span>
            </div>
              <div style="border-left:1px solid var(--rgt-01)" class="column align-center w-full g-5px">
                <span class="uppercase font-size-07 opacity-07">ACTIVATED</span>
                <span class="font-weight-800">{{ number_format($total_activated ?? 0) }}</span>
            </div>
        </div>
        {{-- new element --}}
        <div class="w-full column p-15px br-10px box-shadow g-10px bg-light">
            <strong class="font-weight-800 font-size-1rem">Your referrals ({{ number_format($total_invited ?? 0) }})</strong>
        @if ($referrals->isEmpty())
        <div class="hr" vitecss-type="solid"></div>
            <span class="row w-full align-center justify-center text-align-center opacity-07 no-select">&mdash; No referral yet &mdash;</span>
        @else
            @foreach ($referrals as $data)
                <div class="row border-bottom-width-1px border-bottom-style-solid border-bottom-color-rgt-01 p-bottom-10px w-full align-center g-10px space-between">
                    <div class="column g-5px">
                    <span class="font-size-09rem font-weight-700">{{ substr($data->username,0,2) }}******</span>
                    <small class="opacity-07">{{ $data->date->format('jS M Y, h:i A') }}</small>
                    </div>
                    @if ($data->package)
                    <div class="status green">Successfull</div>
                        @else
                    <div class="status gold">pending</div>

                    @endif
                </div>
            @endforeach
        @endif
        </div>
    </section>
@endsection