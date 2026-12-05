@extends('layout.users.app')
@section('title')
    Buy Airtime
@endsection
@section('main')
    <section x-data="{ 
        Network : {
            Name : '',
            Id : ''
        },
        Amount : ''
     }" class="w-full column g-10px">
        <strong class="font-weight-900 desc">Buy Airtime</strong>
        <span class="opacity-07">Pay instantly from your wallet.</span>
          {{-- new --}}
     <div style="background:linear-gradient(to bottom right,var(--primary),var(--primary-light))" class="w-full p-15px br-15px bg-primary primary-text column g-10px">
        <small>{{ collect(json_decode(file_get_contents(database_path('data/balances.json'))))->where('key','deposit_balance')->first()->name }}</small>
     <strong class="desc font-weight-900">&#8358;<span>{{ number_format(Auth::guard('users')->user()->deposit_balance) }}</span></strong>
    <button x-on:click="Vitecss.navigate('{{ url('users/deposit') }}')" class="w-full row g-5px font-weight-700 align-center justify-center br-10px h-40px bg-primary-text border-none c-primary">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <path d="m3,16v3c0,1.105.895,2,2,2h14c1.105,0,2-.895,2-2v-3" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
    <polyline points="12 3 12 15 12 14" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polyline>
    <polyline points="7 10 12 15 17 10" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polyline>
  </g>
</svg> 
        Fund Wallet
    </button>
    </div>
       <form x-on:submit="PostRequest($event,$el,function(response){
        let data=JSON.parse(response);
        if(data.status == 'success'){
            Vitecss.navigate('{{ url()->current() }}');
        }
       })" action="{{ url('users/post/buy/airtime/process') }}" method="POST" class="w-full p-15px column g-20px bg-light br-10px border-width-1px border-style-solid border-color-rgt-01">
        <input type="hidden" class="inp input" name="_token" value="{{ @csrf_token() }}">
        <input type="hidden" class="inp input" name="network_name" x-bind:value="Network.Name">
        <input type="hidden" class="inp input" name="network_id" x-bind:value="Network.Id">
        {{-- new input --}}
        <div class="w-full column g-5px">
            <label>Phone Number</label>
            <div class="cont">
                <input name="phone_number" type="number" placeholder="09012345678" inputmode="numeric" class="inp input required">
            </div>
        </div>
         {{-- new input --}}
        <div class="w-full column g-5px">
            <label>Network</label>
           <div class="row no-select font-size-06rem align-center g-10px space-between w-full">
            {{-- new --}}
            <div x-on:click="
            Network.Name = 'mtn';
            Network.Id = '01';
            " x-bind:class="Network.Name == 'mtn' ? 'bg-primary-01 border-width-1px border-style-solid border-color-primary' : 'bg-rgt-005 border-width-1px border-style-solid border-color-rgt-01'" class="column align-center g-5px p-10px br-15px w-full max-w-200px">
                <div style="background:#ffcc00;color:black;" class="column ws-nowrap overflow-hidden h-35px w-35px circle no-select align-center font-weight-800 justify-center p-5px">
                    MTN
                </div>
                <span>MTN</span>
            </div>
             {{-- new --}}
            <div x-on:click="
            Network.Name = 'airtel';
            Network.Id = '04';
            " x-bind:class="Network.Name == 'airtel' ? 'bg-primary-01 border-width-1px border-style-solid border-color-primary' : 'bg-rgt-005 border-width-1px border-style-solid border-color-rgt-01'" class="column align-center g-5px p-10px br-15px w-full max-w-200px">
                <div style="background:#e40000;color:white;" class="column ws-nowrap overflow-hidden h-35px w-35px circle no-select align-center font-weight-800 justify-center p-5px">
                    Airtel
                </div>
                <span>Airtel</span>
            </div>
             {{-- new --}}
            <div x-on:click="
            Network.Name = 'glo';
            Network.Id = '02';
            " x-bind:class="Network.Name == 'glo' ? 'bg-primary-01 border-width-1px border-style-solid border-color-primary' : 'bg-rgt-005 border-width-1px border-style-solid border-color-rgt-01'" class="column align-center g-5px p-10px br-15px w-full max-w-200px">
                <div style="background:#02b11a;color:white;" class="column ws-nowrap overflow-hidden h-35px w-35px circle no-select align-center font-weight-800 justify-center p-5px">
                    Glo
                </div>
                <span>Glo</span>
            </div>
              {{-- new --}}
            <div x-on:click="
            Network.Name = '9mobile';
            Network.Id = '03';
            " x-bind:class="Network.Name == '9mobile' ? 'bg-primary-01 border-width-1px border-style-solid border-color-primary' : 'bg-rgt-005 border-width-1px border-style-solid border-color-rgt-01'" class="column align-center g-5px p-10px br-15px w-full max-w-200px">
                <div style="background:#006b3f;color:white;" class="column font-size-04rem ws-nowrap overflow-hidden h-35px w-35px circle no-select align-center font-weight-800 justify-center p-5px">
                    9Mobile
                </div>
                <span>9Mobile</span>
            </div>
           </div>
        </div>
        

         {{-- new input --}}
        <div class="w-full column g-5px">
            <label>Amount</label>
            <div class="cont">
                <input x-model="Amount" name="amount" type="number" placeholder="500" inputmode="numeric" class="inp input required">
            </div>
        </div>
        <div class="row align-center flex-wrap g-10px w-full">
            <div x-on:click="
                Amount = 100;
                document.querySelector('input[name=amount]').closest('.cont').classList.remove('empty')
                " class="p-5px p-x-10px c-rgt-07 border-width-1px border-style-solid border-color-rgt-01 bg-rgt-005 br-1000px w-fit">
                &#8358;100
            </div>
             <div x-on:click="
             Amount = 200;
             document.querySelector('input[name=amount]').closest('.cont').classList.remove('empty')
             " class="p-5px p-x-10px c-rgt-07 border-width-1px border-style-solid border-color-rgt-01 bg-rgt-005 br-1000px w-fit">
                &#8358;200
            </div>
             <div x-on:click="
             Amount = 500;
             document.querySelector('input[name=amount]').closest('.cont').classList.remove('empty')

             " class="p-5px p-x-10px c-rgt-07 border-width-1px border-style-solid border-color-rgt-01 bg-rgt-005 br-1000px w-fit">
                &#8358;500
            </div>
             <div x-on:click="
             Amount = 1000;
             document.querySelector('input[name=amount]').closest('.cont').classList.remove('empty')
             
             " class="p-5px p-x-10px c-rgt-07 border-width-1px border-style-solid border-color-rgt-01 bg-rgt-005 br-1000px w-fit">
                &#8358;1,000
            </div>
             <div x-on:click="
             Amount = 2000;
             document.querySelector('input[name=amount]').closest('.cont').classList.remove('empty');

             " class="p-5px p-x-10px c-rgt-07 border-width-1px border-style-solid border-color-rgt-01 bg-rgt-005 br-1000px w-fit">
                &#8358;2,000
            </div>
        </div>
        <button x-on:click="
        if(Network.Id == ''){
            $event.preventDefault();
            return;
        }
        " class="post">Continue</button>
    </form>
    </section>
@endsection