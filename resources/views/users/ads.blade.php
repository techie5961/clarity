@extends('layout.users.app')
@section('title')
   My Ads
@endsection
@section('main')
    <section class="w-full column g-10px">
        <div class="w-full br-15px p-15px border-width-1px m-bottom-10px border-style-solid border-color-rgt-02 column g-10px">
            <div class="row align-center g-10px space-between">
                <span>Total Ads Posted</span>
                <div class="h-30px w-30px circle bg-rgt-005 p-5px row align-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 32 32">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <circle cx="6" cy="7" r="3" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></circle>
    <line x1="15" y1="7" x2="29" y2="7" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
    <line x1="15" y1="14" x2="29" y2="14" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
    <circle cx="6" cy="21" r="3" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></circle>
    <line x1="15" y1="21" x2="29" y2="21" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
    <line x1="15" y1="28" x2="29" y2="28" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
  </g>
</svg>
                </div>
            </div>
            <strong class="desc font-weight-900">{{ number_format($total) }}</strong>
        </div>
       <div class="row align-center g-10px space-between w-full">
        <span class="font-weight-900 font-size-1rem">My Ads</span>
         <button x-on:click="Vitecss.navigate('{{ url('users/advertise') }}')" class="bg-primary row align-center g-5px br-10px h-30px p-x-10px m-left-auto border-none primary-text">
           <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <line x1="21" y1="12" x2="3" y2="12" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
    <line x1="12" y1="3" x2="12" y2="21" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
  </g>
</svg>
            Create Ad
        </button>
       </div>
        @if ($ads->isEmpty())
            @include('components.utilities',[
                'empty' => true,
                'text' => 'You haven\'t created any tasks yet.
Tap "Create Ad" to launch your first campaign.'
            ])
        @else
           <div style="grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr))" class="w-full grid place-center g-10px">
             @foreach ($ads as $data)
                <div class="w-full column g-10px bg-light br-15px p-15px border-width-1px border-style-solid border-color-rgt-01">
                    <div class="row align-center g-5px">
                        <img src="{{ asset('tasks/categories/'.json_decode($data->category)->icon.'') }}" alt="" class="h-20px w-20px no-select no-pointer no-shrink">
                    <span>{{ $data->title }}</span>
                    </div>
                    <div class="hr" vitecss-type="solid"></div>
                    <div class="row align-center g-5px">
                        <span class="opacity-07">Posted : </span>
                        <span>{{ $data->date->diffForHumans() }}</span>
                    </div>
                    <div class="row align-center g-5px">
                        <span class="opacity-07">Completion Rate : </span>
                        <span>{{ number_format($data->completed) }} / {{ number_format($data->slots) }}</span>
                    </div>
                      <div class="row align-center g-5px">
                        <span class="opacity-07 ws-nowrap">Task Link : </span>
                        <a href="{{ $data->link }}" target="_blank" class="ws-nowrap c-primary no-select u text-overflow-ellipsis">{{ $data->link }}</a>
                    </div>
                    <div class="w-full m-top-10px br-1000px row align-center g-5px font-weight-300 p-15px bg-primary-005 c-primary">
                        <svg class="no-shrink" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 48 48">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt"><path d="M24 45C35.598 45 45 35.598 45 24C45 12.402 35.598 3 24 3C12.402 3 3 12.402 3 24C3 35.598 12.402 45 24 45Z" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M24 35V22.5C24 21.1193 22.8807 20 21.5 20H19" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M24 15C24.5523 15 25 14.5523 25 14C25 13.4477 24.5523 13 24 13C23.4477 13 23 13.4477 23 14C23 14.5523 23.4477 15 24 15Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square"></path></g>
</svg>
                        <span>To edit this ad, please contact our support team.</span>
                    </div>
                </div>
            @endforeach
           </div>

           @if ($ads->lastPage() > 1)
               @include('components.utilities',[
                'paginate' => true,
                'data' => $ads
               ])
           @endif
        @endif
    </section>
@endsection