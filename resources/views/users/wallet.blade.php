@extends('layout.users.app')
@section('title')
    Wallet
@endsection
@section('main')
    <section class="w-full column g-10px">
        <div style="background:linear-gradient(to bottom right,var(--primary),var(--primary-light));color:var(--primary-text)" class="w-full br-15px p-15px column g-10px">
           <div class="column g-5px">
             <small>Total Balance</small>
            <div class="row align-center space-between g-10px">
            <strong class="font-size-1-7rem font-weight-800 ws-nowrap text-overflow-ellipsis">
                <span >
                {{ Auth::guard('users')->user()->currency }}<span style="font-family:BBH">{{ number_format(Auth::guard('users')->user()->main_balance + Auth::guard('users')->user()->deposit_balance + Auth::guard('users')->user()->affiliate_balance) }}</span><span style="font-family:BBh;font-size:1rem">.{{ explode('.',number_format(Auth::guard('users')->user()->main_balance + Auth::guard('users')->user()->deposit_balance + Auth::guard('users')->user()->affiliate_balance,2))[1] }}</span>
                </span>
            </strong>
               
            </div>
           </div>
           {{-- new row --}}
           <div class="row w-full align-center g-10px space-between">
            {{-- new --}}
            <div style="background: rgba(255,255,255,0.2);max-width:calc(100%/3)" class="column w-full br-10px g-5px p-10px">
                <small>{{ $balances->where('key','main_balance')->first()->name }}</small>
                <strong class="ws-nowrap text-overflow-ellipsis font-size-1rem">
                    <span >
                    {{ Auth::guard('users')->user()->currency }}<span style="font-family:BBH">{{ number_format(Auth::guard('users')->user()->main_balance) }}</span><span style="font-family:BBH;font-size:0.6rem">.{{ explode('.',number_format(Auth::guard('users')->user()->main_balance,2))[1] }}</span>

                    </span>
                    
                </strong>
            </div>
             {{-- new --}}
            <div style="background: rgba(255,255,255,0.2);max-width:calc(100%/3)" class="column w-full br-10px g-5px p-10px">
                <small>{{ $balances->where('key','deposit_balance')->first()->name }}</small>
                <strong class="ws-nowrap text-overflow-ellipsis font-size-1rem">
                    <span >
                    {{ Auth::guard('users')->user()->currency }}<span style="font-family:BBH">{{ number_format(Auth::guard('users')->user()->deposit_balance) }}</span><span style="font-family:BBH;font-size:0.6rem">.{{ explode('.',number_format(Auth::guard('users')->user()->deposit_balance,2))[1] }}</span>
               
                    </span>
                    
                </strong>
            </div>
             {{-- new --}}
            <div style="background: rgba(255,255,255,0.2);max-width:calc(100%/3)" class="column w-full br-10px g-5px p-10px">
                <small>{{ $balances->where('key','affiliate_balance')->first()->name }}</small>
                <strong class="ws-nowrap text-overflow-ellipsis font-size-1rem">
                   <span >
                    {{ Auth::guard('users')->user()->currency }}<span style="font-family:BBH">{{ number_format(Auth::guard('users')->user()->affiliate_balance) }}</span><span style="font-family:BBH;font-size:0.6rem">.{{ explode('.',number_format(Auth::guard('users')->user()->affiliate_balance,2))[1] }}</span>
                  </span>
                    
                </strong>
            </div>
           </div>
        </div>
        <div style="grid-template-columns: repeat(auto-fit,minmax(min(25%,300px),1fr))" class="w-full grid place-center g-10px">
             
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
              {{-- new --}}
            @php
                $url = url('users/bank')
            @endphp
            <div style="box-shadow:none;border:1px solid var(--rgt-01)" x-on:click="Vitecss.navigate('{{ $url }}')" class="column pc-pointer align-center box-shadow bg-light w-full br-10px p-15px g-5px">
                <div class="br-10px bg-primary-01 column align-center justify-center h-40px w-40px c-primary">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor"><path d="M17 22V18.5V19" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M7 10.01V10" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M12 8H15" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M9 22V18.7577C7.17531 18.225 5.5 16.5 5 14.4973L2 13V8.09467L6 6.46664V2.5C7.43764 1.78118 9.27279 2.19602 9.9798 4L14.5 4C18.6421 4 22 7.35786 22 11.5C22 15.6421 18.6421 19 14.5 19H13" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path></g>
</svg>
                </div>
                <span class="font-weight-700">Bank</span>
                <small class="opacity-07">Bank card</small>
            </div>
              {{-- new --}}
            @php
                $url = url('users/transactions')
            @endphp
            <div style="box-shadow:none;border:1px solid var(--rgt-01)" x-on:click="Vitecss.navigate('{{ $url }}')" class="column pc-pointer align-center box-shadow bg-light w-full br-10px p-15px g-5px">
                <div class="br-10px bg-primary-01 column align-center justify-center h-40px w-40px c-primary">
                 <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20">
  <g fill="currentColor">
    <polygon points="4.367 3.044 3.771 6.798 7.516 6.145 4.367 3.044" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" fill="currentColor"></polygon>
    <polyline points="10 7 10 10 12 12" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></polyline>
    <path d="m5,5.101c1.271-1.297,3.041-2.101,5-2.101,3.866,0,7,3.134,7,7s-3.134,7-7,7c-3.526,0-6.444-2.608-6.929-6" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
  </g>
</svg>
                </div>
                <span class="font-weight-700">Records</span>
                <small class="opacity-07">Transactions</small>
            </div>
        </div>
        {{-- new section --}}
        <div class="w-full column bg-light br-10px p-15px g-10px box-shadow">
            <strong class="font-size-1rem font-weight-800">How wallet works</strong>
            <div class="font-size-07rem opacity-06">
                <span class="font-weight-800">
                    {{ $balances->where('key','main_balance')->first()->name }}
                </span>
                <span> &mdash; earned from tasks and ad-completionss. Withdrawable only</span>
            </div>
            <div class="font-size-07rem opacity-06">
                <span class="font-weight-800">
                    {{ $balances->where('key','deposit_balance')->first()->name }}
                </span>
                <span> &mdash; top-ups. Used for ads and buying airtime/data. Never withrawable.</span>
            </div>
            <div class="font-size-07rem opacity-06">
                <span class="font-weight-800">
                    {{ $balances->where('key','affiliate_balance')->first()->name }}
                </span>
                <span> &mdash; referral bonuses. withdrawable only.</span>
            </div>
        </div>
    </section>
@endsection