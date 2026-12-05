@extends('layout.users.app')
@section('title')
    Place Ads
@endsection
@section('main')
    <section x-data="{ 
        Categories : false,
        Category : {
           Icon : false,
           Name : false,
           Id : '',
           Cost : 0
        },
        Slots : '',
        TargetDevice : 'all',
     }" class="w-full column g-10px">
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
    
    <div x-on:click="Vitecss.navigate('{{ url('users/ads') }}')" class="row m-left-auto uppercase align-center g-5px c-primary no-select pointer font-weight-800">
        <span>My Ads</span>
        <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M12.1717 12.0005L9.34326 9.17203L10.7575 7.75781L15.0001 12.0005L10.7575 16.2431L9.34326 14.8289L12.1717 12.0005Z"></path></svg>
    </div>
    {{-- new --}}
        <form action="{{ url('users/post/advertise/process') }}" method="POST" x-on:submit="PostRequest($event,$el,function(response){
            let data=JSON.parse(response);
            if(data.status == 'success'){
                Vitecss.navigate('{{ url('users/ads') }}');
            }
        },null,'Posting....')" class="w-full column g-20px bg-light border-width-1px border-style-solid border-color-rgt-01 br-20px p-15px">
            <strong class="font-size-1rem font-weight-800">Place Ads</strong>
        <input type="hidden" class="inp input" name="_token" value="{{ @csrf_token() }}">
        <input type="hidden" class="inp input" name="target_device" x-bind:value="TargetDevice">
            {{-- new input --}}
            <div class="w-full column g-5px">
                <label>Task type</label>
                <div class="w-full column pos-relative">
                    <div x-on:click="Categories = true;" style="padding:10px;gap:5px;" class="cont">
                        <span x-show="!Category.Id" class="opacity-07">Select task type...</span>
                        <img x-bind:src="Category.Icon" alt="" x-show="Category.Icon" class="h-20px w-20px no-shrink no-select no-pointer">
                        <span x-show="Category.Name" x-text="Category.Name"></span>
                        <input type="hidden" x-bind:value="Category.Id" class="inp input required" name="task_category">

                </div>
                <div x-on:click.outside="Categories = false;" x-show="Categories" class="pos-absolute p-y-5px  z-index-1000 top-full br-10px left-0 right-0 bg-light border-width-1px border-style-solid border-color-rgt-02">
                    @foreach ($categories as $data)
                        <div x-on:click="
                        Category.Id = '{{ $data->id }}';
                        Category.Name = '{{ ucwords(strtolower($data->name)) }}';
                        Category.Icon = '{{ asset('tasks/categories/'.$data->icon.'') }}';
                        Categories = false;
                        Category.Cost = '{{ $data->cost }}';
                        $el.closest('.column').querySelector('.cont').classList.remove('empty');
                        " class="w-full p-10px g-10px row align-center space-between br-inherit">
                            <div class="row align-center g-5px">
                                <img src="{{ asset('tasks/categories/'.$data->icon.'') }}" alt="" class="h-20px w-20px no-shrink no-select no-pointer">
                                <span>{{ ucwords(strtolower($data->name)) }}</span>
                            </div>
                            <small>&#8358;{{ number_format($data->cost) }} / user</small>
                        </div>
                    @endforeach
                </div>
                </div>
            </div>
            {{-- new input --}}
            <div class="w-full column g-5px">
                <label>Task Link</label>
                <div class="cont">
                    <input type="url" class="inp input required" placeholder="https://instagram.com/..." name="task_link">
                </div>
            </div>
             {{-- new input --}}
            <div class="w-full column g-5px">
                <label>Target Device</label>
               <div class="w-full no-select row align-center g-10px bg-rgt-005 br-10px p-3px">
                <div x-on:click="TargetDevice = 'all'" x-bind:class="TargetDevice == 'all' ? 'bg-light box-shadow' : ''" class="w-full pc-pointer p-10px text-align-center br-inherit">
                    All Devices
                </div>
                  <div x-on:click="TargetDevice = 'ios'" x-bind:class="TargetDevice == 'ios' ? 'bg-light box-shadow' : ''" class="w-full pc-pointer p-10px text-align-center br-inherit">
                    iOS
                </div>
                  <div x-on:click="TargetDevice = 'android'" x-bind:class="TargetDevice == 'android' ? 'bg-light box-shadow' : ''" class="w-full pc-pointer p-10px text-align-center br-inherit">
                    Android
                </div>
                
               </div>
               <small x-html="TargetDevice == 'all' ? 'Everyone\'s invited &mdash; earners on any device can take this task.' : (TargetDevice == 'ios' ? 'Only earners on iphone or ipad will see the task' : 'Only earners on Android will see the task')">

               </small>
            </div>

             {{-- new input --}}
            <div class="w-full column g-5px">
                <label>How many Slots / Participants</label>
                <div class="cont">
                    <input x-model="Slots" type="number" inputmode="numeric" class="inp input required" placeholder="E.g 50" name="slots">
                </div>
            </div>
            {{-- new --}}
            <div x-show="Category.Cost && Slots > 0" class="w-full column g-5px p-10px br-10px border-width-1px border-style-solid border-color-primary-02 bg-primary-005 c-primary">
                <small>Total Budget</small>
                <span class="font-weight-700 font-size-1rem" x-html="`&#8358;${FormatNumber(Category.Cost * Slots)}`"></span>
            </div>
            <button class="post">Post Task Now</button>
        </form>
    </section>
@endsection