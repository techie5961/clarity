@extends('layout.users.app')
@section('title')
    Gift Code
@endsection
@section('main')
    <section class="w--full column g-10">
        <form x-on:submit="PostRequest($event,$el,function(response){
                let data=JSON.parse(response);
                if(data.status == 'success'){
                   Vitecss.navigate('{{ url()->current() }}')
                }
            },null,'Redeeming....')" action="{{ url('users/post/redeem/gift/code/process') }}" method="POST" class="w-full column bg-light g-10px br-20px p-20px border-width-1px border-style-solid border-color-rgt-01">
           <strong class="font-size-1rem font-weight-900">Redeem Gift Code</strong>
            {{-- csrf token --}}
            <input type="hidden" class="inp input" name="_token" value="{{ @csrf_token() }}">
           {{-- new input --}}
           <div class="column g-5px w-full">
            <label>Gift Code</label>
            <div class="cont">
                <input type="text" placeholder="XXX-XXX-XXX-XXX" class="inp input required" name="code">
            </div>
           </div>
           <div class="w-full br-15px p-15px bg-primary-005">
            <small>To get gift code, kindly stay active on the platform social communities such as Telegram and whatsapp.</small>
          <br>
            <small class="font-weight-700">Please note that you can only use a gift code once.</small>
        </div>
            <button class="post">
                Redeem Code
            </button>
        </form>
    </section>
@endsection
