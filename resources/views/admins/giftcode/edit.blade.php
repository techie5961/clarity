@extends('layout.admins.app')
@section('title')
   Edit Gift Code
@endsection
@section('main')
    <section class="w-full column g-10">
        <form action="{{ url('admins/post/edit/gift/code/process') }}" method="POST" x-on:submit="PostRequest($event,$el,function(response){
            let data=JSON.parse(response);
            if(data.status == 'success'){
                window.location.href='{{ url('admins/gift/codes/manage') }}';
            }
        },null,'Saving....')" class="w-full bg-light box-shadow br-10px p-15px column g-10px">
          {{-- head --}}
            <div class="row align-center c-primary g-10">
              
                <strong class="desc font-weight-900">Edit Gift Code</strong>
            </div>
            <div class="hr" vitecss-type="dashed"></div>
            {{-- csrf token --}}
            <input type="hidden" value="{{ @csrf_token() }}" class="inp input" name="_token">
            {{-- code id --}}
            <input type="hidden" class="inp input" value="{{ $data->id }}" name="id">
            {{-- new input --}}
            <div class="column w-full g-5">
                <label class="column g-2">
                    <span>Code Value</span>
                    <small class="opacity-07">Enter the value of the gift code(this is the amount that would be rewarded to each user who redeems the code)</small>
                </label>
                <div class="cont">
                    <input value="{{ $data->value }}" name="value" placeholder="E.g {{ $currency }}1,500" type="number" class="inp input required">
                </div>
            </div>
             {{-- new input --}}
            <div class="column w-full g-5">
                <label class="column g-2">
                    <span>Code Limited</span>
                    <small class="opacity-07">How many users is this code limited to(The code would be rendered invalid if the users limit is met)</small>
                </label>
                <div class="cont">
                    <input name="limit" value="{{ $data->limit }}" placeholder="E.g 20 users" type="number" class="inp input required">
                </div>
            </div>

          
            <div class="w-full c-primary column p-15px br-10px bg-primary-005 border-width-1px border-style-solid border-color-primary-04">
                <span>Gift Code</span>
              <strong class="font-size-1rem font-weight-900">{{ $data->code }}</strong>
            </div>
           
            
            {{-- submit btn --}}
            <button class="post">Save Changes</button>
          
        </form>
    </section>
@endsection
@section('js')
    <script class="js">
        function Added(response){
            let data=JSON.parse(response);
            if(data.status == 'success'){
                window.location.href='{{ url('admins/gift/codes/manage') }}';
            }
        }
    </script>
@endsection