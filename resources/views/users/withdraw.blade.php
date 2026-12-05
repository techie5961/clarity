@extends('layout.users.app')
@section('title')
    Withdraw
@endsection
@section('css')
    <style class="css">
        .wallet-empty{
            animation : breathe 0.5s ease;
        }
        @keyframes breathe {
            0%,100%{
                transform: scale(1);
            }
            50%{
                transform: scale(1.1)
            }
        }
    </style>
@endsection
@section('main')
    <section x-data="{ 
        Wallet : false,
        WalletError : {
            Message : false,
            Type : false
        },
        Withdrawal : {
            main_balance : {
                Minimum : {{ $finance_settings->withdrawal->main_balance->minimum }},
                Portal : '{{ $finance_settings->withdrawal->main_balance->portal }}',
                DisplayName : '{{ collect(json_decode(file_get_contents(database_path('data/balances.json'))))->where('key','main_balance')->first()->name }}'
            },
             affiliate_balance : {
                Minimum : {{ $finance_settings->withdrawal->affiliate_balance->minimum }},
                Portal : '{{ $finance_settings->withdrawal->affiliate_balance->portal }}',
                DisplayName : '{{ collect(json_decode(file_get_contents(database_path('data/balances.json'))))->where('key','affiliate_balance')->first()->name }}'

            },
        }
     }" class="w-full column g-10px">
    <form action="{{ url('users/post/withdraw/process') }}" method="POST" x-on:submit="PostRequest($event,$el,function(response){
        let data=JSON.parse(response);
        if(data.status == 'success'){
            Vitecss.navigate('{{ url('users/transactions') }}')
        }
    })" class="column w-full g-10px p-20px border-width-1px border-style-solid border-color-rgt-01 br-15px bg-light">
        {{-- csrf token --}}
        <input type="hidden" name="_token" value="{{ @csrf_token() }}" class="inp input">
        {{-- new input --}}
      <div class="column g-5px w-full">
        <label>Select wallet</label>
        <div class="row no-select align-center g-10px w-full">
            {{-- new --}}
            <div x-bind:class="
            WalletError.Type === 'empty' ? 'wallet-empty' : ''
            " x-bind:style="Wallet == 'main_balance' ? {
                'border-color' : 'var(--primary)',
                'background' : 'var(--primary-005)',
                'color' : 'var(--primary)'
            } : {}" x-on:click="
            Wallet = 'main_balance';
            WalletError.Type = false;
            WalletError.Message = false;
            " class="br-15px bg-light w-full transition-all p-15px column g-10px border-width-1px border-style-solid border-color-rgt-01">
            <strong>{{ $balances->where('key','main_balance')->first()->name }}</strong>
            <strong class="font-size-1rem font-weight-900">&#8358;{{ number_format(Auth::guard('users')->user()->main_balance) }}</strong>
            </div>
             {{-- new --}}
            <div x-init="
            $watch('WalletError.Type', (value) => {
                if(value == 'empty'){
                    setTimeout(() => {
                    $el.classList.add('wallet-empty')
                        setTimeout(() => {
                            WalletError.Type = false;
                        }, 500);
                    
                    }, 400);
                }else{
                    $el.classList.remove('wallet-empty')
                }
            })
            " x-bind:style="Wallet == 'affiliate_balance' ? {
                'border-color' : 'var(--primary)',
                'background' : 'var(--primary-005)',
                'color' : 'var(--primary)'
            } : {}" x-on:click="
            Wallet = 'affiliate_balance';
            WalletError.Type = false;
            WalletError.Message = false;
            " class="br-15px transition-all bg-light w-full p-15px column g-10px border-width-1px border-style-solid border-color-rgt-01">
            <strong>{{ $balances->where('key','affiliate_balance')->first()->name }}</strong>
            <strong class="font-size-1rem font-weight-900">&#8358;{{ number_format(Auth::guard('users')->user()->affiliate_balance) }}</strong>
            </div>
        </div>
        <small class="opacity-07 font-weight-300">
            Tap to select the wallet you want to withdraw from.

        </small>
        <small class="c-red" x-show="WalletError.Message" x-text="WalletError.Message"></small>
        <input x-bind:value="Wallet" name="wallet" type="hidden" class="inp input">
      </div>
        {{-- new input --}}
        <div class="column w-full g-5px m-top-20px">
            <label>Withdrawal amount</label>
            <div class="cont">
            <input placeholder="Enter withdrawal amount" name="amount" type="number" inputmode="numeric" class="inp input required">

            </div>
           <div x-show="Wallet" class="column">
             <small class="font-weight-300">
                Minimum Withdrawal : <span x-text="'&#8358;' + FormatNumber(Withdrawal[Wallet]?.Minimum)"></span>
            </small>
             <small x-show="Wallet" class="font-weight-300">
                Withdrawal Fee : <span >{{ number_format($finance_settings->withdrawal->fee) }}%</span>
            </small>
           </div>
            
        </div>

        {{-- bank --}}
         @isset(Auth::guard('users')->user()->bank)
            <div class="w-full c-primary-dark bg-primary-005 m-top-40px column g-10px br-5px p-15px border-width-1px border-style-solid border-color-primary">
               
                <span>{{ json_decode(Auth::guard('users')->user()->bank)->account_number }}</span>
                <span>{{ json_decode(Auth::guard('users')->user()->bank)->bank_name }}</span>
                <span>{{ json_decode(Auth::guard('users')->user()->bank)->account_name }}</span>
                <span x-on:click.prevent="Vitecss.navigate('{{ url('users/bank') }}')" class="row no-select pc-pointer c-primary font-weight-700 uppercase align-center justify-end g-5px">
                    Edit Bank
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <path d="m10,4h-5c-1.105,0-2,.895-2,2v13c0,1.105.895,2,2,2h13c1.105,0,2-.895,2-2v-5" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
    <line x1="16.25" y1="4.75" x2="19.25" y2="7.75" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="2"></line>
    <path d="m12,15l-4,1,1-4L18,3c.828-.828,2.172-.828,3,0h0c.828.828.828,2.172,0,3l-9,9Z" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
  </g>
</svg>
                </span>
            </div>
             @if (($free_settings->upgrade ?? 'off') == 'on' && ($free_settings->withdrawal ?? 'off') == 'off' && !Auth::guard('users')->user()->package)
       <div class="w-full align-center column p-15px g-10px">
                <div class="w-full br-5px box-shadow no-select p-15px">
                    You are required to upgrade your account to be able to place withdrawals
                </div>
                <button x-on:click.prevent="Vitecss.navigate('{{ url('users/upgrade') }}')" style="font-size:0.8rem;" class="m-top-20px w-full no-select pc-pointer c-primary g-5px uppercase font-weight-700 bg-transparent br-5px p-10px row align-center justify-center border-width-1px border-style-solid border-color-primary">
               
                  CLICK HERE TO UPGRADE
                </button>
            </div>
      
        @else
             <button x-on:click="
        WalletError.Type = false;
        WalletError.Message = false;
        if(!Wallet){
            $event.preventDefault();
            WalletError.Message = 'Please select withdrawal wallet';
            WalletError.Type = 'empty';
            return;
        }
        " x-show="!Wallet || Withdrawal[Wallet]?.Portal == 'on'" style="margin-top:0" class="post">Withdraw</button>
       <div x-show="Wallet && Withdrawal[Wallet]?.Portal == 'off'" class="w-full text-align-center border-width-1px border-style-dotted border-color-rgt-10 bg-rgt-005 p-10px br-10px">
       <span class="font-weight-800" x-text="Withdrawal[Wallet]?.DisplayName"></span> withdrawal unavailable at the moment, please check back later
       </div>
            @endif
        @else
            <small class="font-weight-300 m-top-50px">Withdrawal account not set, you are required to set withdrawal account before placing withdrawals</small>
           <button x-on:click.prevent="Vitecss.navigate('{{ url('users/bank') }}')" style="background:linear-gradient(to bottom,#000,#555);border:1px solid #666;" class="p-10px pc-pointer no-select c-white  br-10px">
            Set Bank Account
           </button>
        @endisset



    </form>
       

    </section>
@endsection