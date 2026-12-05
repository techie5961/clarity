@extends('layout.users.app')
@section('title')
    Deposit
@endsection
@section('main')
    <section class="w-full column g-10px">
        <form action="{{ url('users/post/deposit/initiate') }}" method="POST" x-on:submit="PostRequest($event,$el,function(response){
                let data=JSON.parse(response);
                if(data.status == 'success'){
                    window.location.href=data.action;
                }
        })" class="w-full bg-light br-15px p-15px border-width-1px border-style-solid border-color-rgt-01 column g-10px">
          <span class="font-size-1rem">Fund your {{ config('app.name') }} wallet</span>
          <span class="c-dim">Minimum deposit is <strong>&#8358;{{ number_format($finance_settings->minimum_deposit) }}</strong></span> 
           <div class="hr" vitecss-type="dashed"></div>
           <input type="hidden" class="inp input" name="_token" value="{{ @csrf_token() }}">
          {{-- new input --}}
            <div class="column m-top-20px g-5px">
                <label>Amount</label>
                <div class="cont">
                    <input type="number" name="amount" placeholder="Enter amount (MIN: ₦{{ number_format($finance_settings->minimum_deposit) }})" class="inp input required">
                </div>
            </div>
            <button class="post">Deposit</button>
        </form>
    </section>
@endsection