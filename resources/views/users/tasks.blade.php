@extends('layout.users.app')
@section('title')
    Tasks
@endsection
@section('main')
    <section x-data="{ 
        Warning : false,
        TaskID : ''
     }" x-init="
     $watch('Warning', (value) => {
        if(value){
        document.body.classList.add('overflow-hidden');
     }else{
        document.body.classList.remove('overflow-hidden');
     }
     })
     " class="w-full column g-10px">
         <div class="row align-center g-10px space-between">
            <strong class="font-weight-800 font-size-1rem">Available Tasks</strong>
           <span x-on:click="Vitecss.navigate('{{ url('users/task/submissions') }}')" class="no-select pc-pointer c-primary font-size-08rem">
            <span class="font-weight-800">MY SUBMISSIONS</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12">
  <g fill="currentColor">
    <polyline points="4.25 10.25 8.5 6 4.25 1.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></polyline>
  </g>
</svg>
           </span>
           </div>
           @if (!Auth::guard('users')->user()->package && ($free_settings->upgrade ?? 'off') == 'on')
               <div class="w-full bg-primary-008 border-left-width-4px border-left-style-solid border-left-color-primary br-10px p-15px column g-10px">
             <div class="row align-center g-5px">
                  <svg class="c-primary" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M9 1C4.5889 1 1 4.5889 1 9C1 13.4111 4.5889 17 9 17C13.4111 17 17 13.4111 17 9C17 4.5889 13.4111 1 9 1ZM9.75 12.75C9.75 13.1641 9.4141 13.5 9 13.5C8.5859 13.5 8.25 13.1641 8.25 12.75V9.5H7.75C7.3359 9.5 7 9.1641 7 8.75C7 8.3359 7.3359 8 7.75 8H8.5C9.1895 8 9.75 8.5605 9.75 9.25V12.75ZM9 6.75C8.448 6.75 8 6.301 8 5.75C8 5.199 8.448 4.75 9 4.75C9.552 4.75 10 5.199 10 5.75C10 6.301 9.552 6.75 9 6.75Z" fill="currentColor"></path>
  </g>
</svg>
                <span class="font-weight-800">Limited Access</span>
             </div>
             <span>You can complete featured tasks and earn more! <span x-on:click="Vitecss.navigate('{{ url('users/upgrade') }}')" class="c-primary font-weight-800 no-select">Activate your account</span> to unlock all user sponsored tasks and instant withdrawals.</span>
               </div>
           @endif
        @if ($tasks->isEmpty())
            @include('components.utilities',[
                'empty' => true,
                'text' => 'No task available at the moment, please check back later'
            ])
        @else
          <div style="grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr)) " class="grid w-full g-10px">
            @foreach ($tasks as $data)
              <div class="w-full border-width-1px border-style-solid border-color-rgt-01 g-10px column bg-light br-10px p-15px">
                <div class="row align-center g-10px w-full">
                    <img src="{{ asset('tasks/categories/'.$data->category->icon.'') }}" alt="" class="w-30px">
             <div class="column">
                   <strong class="font-weight-900">{{ $data->title }}</strong>
                <small class="opacity-07">Click the <i>"START TASK"</i> button below to perform the task and claim its reward.</small>
            
             </div>
                </div>
                <span class="font-weight-800 display-none">
                    Reward : &#8358;{{ number_format($data->earning,2) }}
                </span>
                <small class="opacity-08">
                    Submissions: {{ number_format($data->completed) }} / {{ number_format($data->slots) }}
                </small>
               
                <div class="w-full h-3px br-1000px bg-rgt-01 overflow-hidden">
                    <div style="width:{{ min(100,($data->completed / $data->slots)*100) }}%" class="br-inherit h-full bg-primary">

                    </div>
                </div>
               <div class="row align-center w-full space-between g-10px">
                 <span>
                    <span class="opacity-07 font-size-06rem">Earn</span> <br> 
                    <span class="font-weight-900">
                        &#8358;{{ number_format($data->earning,2) }}
                    </span>
                </span>
                <button x-on:click="
                TaskID = '{{ $data->id }}';
                Warning = true;

                " style="font-size:0.7rem;" class="br-10px bg-transparent font-weight-800 m-left-auto pc-pointer c-text w-fit p-10px font-size-08rem border-width-1px border-style-solid border-color-rgt-03 row align-center g-5px">
                    START TASK
                </button>
               </div>

              </div>
          @endforeach
           @if ($tasks->lastPage() > 1)
            @include('components.utilities',[
                'paginate' => true,
                'data' => $tasks
            ])
        @endif
          </div>

            {{-- warning --}}
        <div x-on:click="Warning = false" x-show="Warning" x-transition:enter-start="fade-enter" x-transition:enter-end="fade-enter-end" x-transition:leave-start="fade-leave" x-transition:leave-end="fade-leave-end" class="pos-fixed transition-all column align-center justify-end inset-0 z-index-5000 bg-black-transparent no-select">
            <div x-on:click.stop="" x-show="Warning" x-transition:enter-start="bottom-enter" x-transition:enter-end="bottom-enter-end" x-transition:leave-start="bottom-leave-start" x-transition:leave-end="bottom-leave-end" class="w-full transition-all bg-light max-w-500px br-top-right-20px br-top-left-20px p-15px column g-10px">
                {{-- icon --}}
                <div style="background:rgba(255, 153, 0,0.5)" class="h-50px w-50px circle p-5px column align-center justify-center">
                    <div style="background:rgb(255, 153, 0);" class="h-full w-full br-inherit column c-white align-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <circle cx="12" cy="16.75" r="1.25" fill="currentColor" stroke-width="0"></circle>
    <line x1="12" y1="13" x2="12" y2="9" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></line>
    <path d="m10.171,4.06l-7.899,13.783c-.806,1.406.209,3.157,1.829,3.157h15.798c1.62,0,2.635-1.751,1.829-3.157l-7.899-13.783c-.81-1.413-2.849-1.413-3.659,0Z" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
  </g>
</svg>
                    </div>
                </div>
                <strong class="font-weight-900 font-size-1-3rem">Before you start this task</strong>
                <span>
                    Only continue if you have an active account on the required platform.
                </span>
                <span>
                    Accepting a task without an active account on the required platform, or submitting fake proof, <strong class="font-weight-900">can get your account permanently banned and your earnings forfeited.</strong>
                </span>
                <button x-on:click="Warning = false;Vitecss.navigate('{{ url('users/task?id=') }}' + TaskID)" style="color:var(--primary-text);font-size:0.8rem;background:linear-gradient(to right,var(--primary),var(--primary-light))" class="border-none uppercase font-weight-700 no-select pc-pointer br-10px p-10px">
                I Understand, Continue
            </button>
             <button x-on:click="Warning = false;" style="color:var(--text);font-size:0.8rem;background:transparent;border:1px solid var(--rgt-03)" class="border-none uppercase font-weight-700 no-select pc-pointer br-10px p-10px">
               Cancel
            </button>
            
            </div>
        </div>
       
        @endif

      
    </section>
@endsection