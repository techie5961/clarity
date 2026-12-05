@extends('layout.admins.app')
@section('title')
    Manage Packages
@endsection
@section('main')
    <section x-data="{ 
        Popup : false,
        Id : 0
     }" x-init="
     $watch('Popup', (value) => {
        if(value){
            document.body.classList.add('overflow-hidden');
        }else{
            document.body.classList.remove('overflow-hidden');

        }
     })
     " class="w-full column g-10px">
         {{-- analytic --}}
        <div style="border:1px solid var(--rgt-01);" class="p-20 w-full br-primary bg-light column g-10">
            <div class="row w-full g-10">
               <div class="h-50 perfect-square br-primary column align-center justify-center" style="border:1px solid #4caf50;background:rgba(0,255,0,0.1);color:#4caf50;">
<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
  <g fill="currentColor"><path d="M15 18L21 18" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M15 6L21 6" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M6 9.5C7.933 9.5 9.5 7.933 9.5 6C9.5 4.067 7.933 2.5 6 2.5C4.067 2.5 2.5 4.067 2.5 6C2.5 7.933 4.067 9.5 6 9.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M6 21.5C7.933 21.5 9.5 19.933 9.5 18C9.5 16.067 7.933 14.5 6 14.5C4.067 14.5 2.5 16.067 2.5 18C2.5 19.933 4.067 21.5 6 21.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"></path></g>
</svg>                  </div>
                <div class="column g-5">
                     <span>Total Packages</span>
                    <strong class="font-1 font-weight-900">{{ number_format($total_packages) }}</strong>
                </div>
            </div>
        </div>

        @if ($packages->isEmpty())
            @include('components.utilities',[
                'empty' => true
            ])
        @else
        <div style="grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr))" class="grid w-full place-center g-10px">
 @foreach ($packages as $data)
                <div class="w-full column g-10px p-15px br-10px bg-light border-width-1px border-style-solid border-color-rgt-01">
                    <div class="row align-center g-10px space-between">
                         <span class="font-weight-900 font-size-1rem">{{ $data->package_name }}</span>
                    <div class="status {{ $data->status == 'active' ? 'green' : 'gold' }}">{{ $data->status }}</div>
      
                    </div>
                    <div class="hr" vitecss-type="solid"></div>
                    <div>
                        <span class="opacity-07">Package cost : </span>
                        <span>&#8358;{{ number_format($data->package_cost,2) }}</span>
                    </div>
                    <div>
                        <span class="opacity-07">Earning per Ref : </span>
                        <span>&#8358;{{ number_format($data->earning_per_ref,2) }}</span>
                    </div>
                     <div>
                        <span class="opacity-07">Daily Tasks : </span>
                        <span>{{ number_format($data->daily_tasks) }}</span>
                    </div>
                     <div>
                        <span class="opacity-07">Added : </span>
                        <span>{{ $data->date->diffForHumans() }}</span>
                    </div>
                     <div>
                        <span class="opacity-07">Last Updated : </span>
                        <span>{{ $data->updated->diffForHumans() }}</span>
                    </div>
                    <div class="hr" vitecss-type="solid"></div>
                    <div class="row align-center g-10px space-between">
                        <button x-on:click="window.location.href='{{ url('admins/packages/edit?id='.$data->id.'') }}'" class="btn-green">Edit</button>
                        <button x-on:click="Id = '{{ $data->id }}'; Popup = true;" class="btn-red">Delete</button>
                    </div>
                </div>
            @endforeach
        </div>
           
        @endif
        @if ($packages->lastPage() > 1)
            @include('components.utilities',[
                'paginate' => true,
                'data' => $packages
            ])
        @endif
        <section x-show="Popup" x-transition:enter-start="fade-enter" x-transition:enter-end="fade-enter-end" x-transition:leave-start="fade-leave" x-transition:leave-end="fade-leave-end" class="pos-fixed transition-all z-index-5000 bg-black-transparent inset-0 column align-center justify-center g-10px p-30px">
            <div class="w-full max-w-500px column p-15px g-10px br-10px bg-light">
                <strong class="font-weight-900 text-align-center font-size-1-2rem">Delete this package</strong>
                <span class="text-align-center">
                    Confirm to delete this package, this action cannot be undone
                </span>
                <div class="w-full space-between row align-center g-10px">
                    <button x-on:click="window.location.href='{{ url('admins/delete/package?id=') }}' + Id" class="btn-green">Confirm</button>
                    <button x-on:click="Popup = false;" style="background:black;color:white;" class="btn-green">Cancel</button>
                </div>
            </div>
        </section>
    </section>
@endsection