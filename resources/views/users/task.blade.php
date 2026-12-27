@extends('layout.users.app')
@section('title')
    Task
@endsection
@section('css')
    <style class="css">
        img[vitecss-photo-preview]{
            max-height:100% !important;
            max-width:50% !important;
            height:100% !important;
            width:auto !important;
            
        }
    </style>
@endsection
@section('main')
    <section class="w-full column g-10px">
        {{-- new element --}}
        <div class="w-full overflow-hidden column br-10px bg-light border-width-1px border-style-solid border-color-rgt-01">
          {{-- new --}}
            <div class="w-full row bg-primary primary-text align-center g-10px p-15px">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor"><path d="M9 16.25C13.004 16.25 16.25 13.004 16.25 9C16.25 4.996 13.004 1.75 9 1.75C4.996 1.75 1.75 4.996 1.75 9C1.75 13.004 4.996 16.25 9 16.25Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M9 12.75V9.25C9 8.9739 8.7761 8.75 8.5 8.75H7.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M9 6.75C8.448 6.75 8 6.301 8 5.75C8 5.199 8.448 4.75 9 4.75C9.552 4.75 10 5.199 10 5.75C10 6.301 9.552 6.75 9 6.75Z" fill="currentColor" data-stroke="none" stroke="none"></path></g>
</svg>
                <span class="font-weight-800">Task Details</span>
            </div>
            {{-- new --}}
            <div class="w-full align-center column p-15px g-10px">
                <img src="{{ asset('tasks/categories/'.json_decode($task->category)->icon.'') }}" alt="" class="w-40px no-shrink no-select no-pointer">
           <strong class="font-weight-900">{{ $task->title }}</strong>
            {{-- new row --}}
           <span>
            <span class="font-weight-800">
            Earn:
            </span>
            <span>&#8358;{{ number_format($task->earning) }}</span>
           </span>
            {{-- new row --}}
           <span>
            <span class="font-weight-800">
            Submissions:
            </span>
            <span>{{ number_format($task->completed) }} / {{ number_format($task->slots) }}</span>
           </span>
           {{-- new --}}
           @if (($free_settings->upgrade ?? 'off') =='on')
              @if (Auth::guard('users')->user()->package)
                   <div style="color:green;" class="w-full row br-5px align-center justify-center p-10px g-5px bg-green-transparent c-green">
           <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor"><path opacity="0.4" d="M3.87311 14.877C4.28732 14.877 4.62311 14.5412 4.62311 14.127C4.62311 13.7128 4.28732 13.377 3.87311 13.377C3.45889 13.377 3.12311 13.7128 3.12311 14.127C3.12311 14.5412 3.45889 14.877 3.87311 14.877Z" fill="currentColor"></path> <path opacity="0.4" d="M1.75009 9.75C2.16431 9.75 2.50009 9.41421 2.50009 9C2.50009 8.58579 2.16431 8.25 1.75009 8.25C1.33588 8.25 1.00009 8.58579 1.00009 9C1.00009 9.41421 1.33588 9.75 1.75009 9.75Z" fill="currentColor"></path> <path opacity="0.4" d="M3.87311 4.623C4.28732 4.623 4.62311 4.28721 4.62311 3.873C4.62311 3.45879 4.28732 3.123 3.87311 3.123C3.45889 3.123 3.12311 3.45879 3.12311 3.873C3.12311 4.28721 3.45889 4.623 3.87311 4.623Z" fill="currentColor"></path> <path opacity="0.4" d="M6.2261 16.448C6.64032 16.448 6.9761 16.1122 6.9761 15.698C6.9761 15.2838 6.64032 14.948 6.2261 14.948C5.81189 14.948 5.4761 15.2838 5.4761 15.698C5.4761 16.1122 5.81189 16.448 6.2261 16.448Z" fill="currentColor"></path> <path opacity="0.4" d="M2.30209 12.524C2.71631 12.524 3.05209 12.1882 3.05209 11.774C3.05209 11.3598 2.71631 11.024 2.30209 11.024C1.88788 11.024 1.55209 11.3598 1.55209 11.774C1.55209 12.1882 1.88788 12.524 2.30209 12.524Z" fill="currentColor"></path> <path opacity="0.4" d="M2.30209 6.976C2.71631 6.976 3.05209 6.64021 3.05209 6.226C3.05209 5.81178 2.71631 5.476 2.30209 5.476C1.88788 5.476 1.55209 5.81178 1.55209 6.226C1.55209 6.64021 1.88788 6.976 2.30209 6.976Z" fill="currentColor"></path> <path opacity="0.4" d="M6.2261 3.052C6.64032 3.052 6.9761 2.71622 6.9761 2.302C6.9761 1.88779 6.64032 1.552 6.2261 1.552C5.81189 1.552 5.4761 1.88779 5.4761 2.302C5.4761 2.71622 5.81189 3.052 6.2261 3.052Z" fill="currentColor"></path> <path d="M9.00009 17C8.58599 17 8.25009 16.6641 8.25009 16.25C8.25009 15.8359 8.58599 15.5 9.00009 15.5C12.5841 15.5 15.5001 12.584 15.5001 9C15.5001 5.416 12.5841 2.5 9.00009 2.5C8.58599 2.5 8.25009 2.1641 8.25009 1.75C8.25009 1.3359 8.58599 1 9.00009 1C13.4112 1 17.0001 4.5889 17.0001 9C17.0001 13.4111 13.4112 17 9.00009 17Z" fill="currentColor"></path> <path d="M8.00011 12.5C7.78771 12.5 7.58511 12.4102 7.44251 12.252L5.19251 9.752C4.91561 9.4439 4.94051 8.9698 5.24821 8.6924C5.55631 8.4165 6.03041 8.44039 6.30781 8.74809L7.95621 10.5801L11.6569 5.79151C11.9103 5.46291 12.3815 5.40329 12.7087 5.65669C13.0363 5.90959 13.0969 6.3808 12.8435 6.7085L8.59351 12.2085C8.45781 12.3848 8.25071 12.4912 8.02861 12.4995C8.01881 12.5 8.00941 12.5 8.00011 12.5Z" fill="currentColor"></path></g>
</svg>
            <span>You can submit this task now</span>
           </div>
              @else
                   <div style="color:rgb(92, 70, 15);" class="w-full row br-5px align-center justify-center p-10px g-5px bg-gold-transparent c-gold">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor"><path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M12 16V12H10" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M12 8.01V8" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path></g>
</svg>
            <span>Upgrade your account to perform this task</span>
           </div>
              @endif
           @else
                <div style="color:green;" class="w-full row br-5px align-center justify-center p-10px g-5px bg-green-transparent c-green">
           <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor"><path opacity="0.4" d="M3.87311 14.877C4.28732 14.877 4.62311 14.5412 4.62311 14.127C4.62311 13.7128 4.28732 13.377 3.87311 13.377C3.45889 13.377 3.12311 13.7128 3.12311 14.127C3.12311 14.5412 3.45889 14.877 3.87311 14.877Z" fill="currentColor"></path> <path opacity="0.4" d="M1.75009 9.75C2.16431 9.75 2.50009 9.41421 2.50009 9C2.50009 8.58579 2.16431 8.25 1.75009 8.25C1.33588 8.25 1.00009 8.58579 1.00009 9C1.00009 9.41421 1.33588 9.75 1.75009 9.75Z" fill="currentColor"></path> <path opacity="0.4" d="M3.87311 4.623C4.28732 4.623 4.62311 4.28721 4.62311 3.873C4.62311 3.45879 4.28732 3.123 3.87311 3.123C3.45889 3.123 3.12311 3.45879 3.12311 3.873C3.12311 4.28721 3.45889 4.623 3.87311 4.623Z" fill="currentColor"></path> <path opacity="0.4" d="M6.2261 16.448C6.64032 16.448 6.9761 16.1122 6.9761 15.698C6.9761 15.2838 6.64032 14.948 6.2261 14.948C5.81189 14.948 5.4761 15.2838 5.4761 15.698C5.4761 16.1122 5.81189 16.448 6.2261 16.448Z" fill="currentColor"></path> <path opacity="0.4" d="M2.30209 12.524C2.71631 12.524 3.05209 12.1882 3.05209 11.774C3.05209 11.3598 2.71631 11.024 2.30209 11.024C1.88788 11.024 1.55209 11.3598 1.55209 11.774C1.55209 12.1882 1.88788 12.524 2.30209 12.524Z" fill="currentColor"></path> <path opacity="0.4" d="M2.30209 6.976C2.71631 6.976 3.05209 6.64021 3.05209 6.226C3.05209 5.81178 2.71631 5.476 2.30209 5.476C1.88788 5.476 1.55209 5.81178 1.55209 6.226C1.55209 6.64021 1.88788 6.976 2.30209 6.976Z" fill="currentColor"></path> <path opacity="0.4" d="M6.2261 3.052C6.64032 3.052 6.9761 2.71622 6.9761 2.302C6.9761 1.88779 6.64032 1.552 6.2261 1.552C5.81189 1.552 5.4761 1.88779 5.4761 2.302C5.4761 2.71622 5.81189 3.052 6.2261 3.052Z" fill="currentColor"></path> <path d="M9.00009 17C8.58599 17 8.25009 16.6641 8.25009 16.25C8.25009 15.8359 8.58599 15.5 9.00009 15.5C12.5841 15.5 15.5001 12.584 15.5001 9C15.5001 5.416 12.5841 2.5 9.00009 2.5C8.58599 2.5 8.25009 2.1641 8.25009 1.75C8.25009 1.3359 8.58599 1 9.00009 1C13.4112 1 17.0001 4.5889 17.0001 9C17.0001 13.4111 13.4112 17 9.00009 17Z" fill="currentColor"></path> <path d="M8.00011 12.5C7.78771 12.5 7.58511 12.4102 7.44251 12.252L5.19251 9.752C4.91561 9.4439 4.94051 8.9698 5.24821 8.6924C5.55631 8.4165 6.03041 8.44039 6.30781 8.74809L7.95621 10.5801L11.6569 5.79151C11.9103 5.46291 12.3815 5.40329 12.7087 5.65669C13.0363 5.90959 13.0969 6.3808 12.8435 6.7085L8.59351 12.2085C8.45781 12.3848 8.25071 12.4912 8.02861 12.4995C8.01881 12.5 8.00941 12.5 8.00011 12.5Z" fill="currentColor"></path></g>
</svg>
            <span>You can submit this task now</span>
           </div>
           @endif
            </div>
        </div>
          {{-- new element --}}
        <div class="w-full overflow-hidden column br-10px bg-light border-width-1px border-style-solid border-color-rgt-01">
          {{-- new --}}
            <div class="w-full row bg-primary primary-text align-center g-10px p-15px">
               <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <polyline points="21 3 21 18 16 14 11 18 11 3" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="2"></polyline>
    <rect x="3" y="3" width="26" height="26" rx="3" ry="3" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></rect>
  </g>
</svg>
                <span class="font-weight-800">Guide</span>
            </div>
            {{-- new --}}
            <div class="w-full align-center column p-15px g-10px">
              <span>&bull; Click the <i class="c-primary">"VIEW LINK"</i> button below to perform the task.</span>
              <span>&bull; Please ensure you are logged in to the required social media account.</span>
              <span>&bull; Not performing the task and claiming its reward might lead to your account permanently suspended and all your earnings forfeited.</span>
              <span>&bull; Submitting fake proof might lead to your account permanently suspended and all your earnings forfeited.</span>
                <button x-on:click="window.open('{{ $task->link }}')" class="w-full m-top-20px no-select pc-pointer c-primary g-5px uppercase font-weight-700 bg-transparent br-5px p-10px row align-center justify-center border-width-1px border-style-solid border-color-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor"><path d="M9.42389 16.1918C9.12129 16.2302 8.8129 16.25 8.5 16.25C4.496 16.25 1.25 13.004 1.25 9C1.25 4.996 4.496 1.75 8.5 1.75C12.504 1.75 15.75 4.996 15.75 9C15.75 9.0876 15.7485 9.1748 15.7454 9.2616" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M11.126 10.768L17.066 12.938C17.316 13.029 17.309 13.386 17.055 13.467L14.336 14.337L13.466 17.056C13.385 17.31 13.028 17.317 12.937 17.067L10.767 11.127C10.685 10.904 10.902 10.687 11.126 10.768Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M15.75 9C15.75 7.343 12.504 6 8.5 6C4.496 6 1.25 7.343 1.25 9C1.25 10.5718 4.17251 11.8618 7.89291 11.9897" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path> <path d="M11.458 7.78271C11.2184 4.35851 9.9851 1.75 8.5 1.75C6.843 1.75 5.5 4.996 5.5 9C5.5 13.004 6.843 16.25 8.5 16.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" fill="none"></path></g>
</svg>
                    Visit Link
                </button>
            </div>
        </div>
          {{-- new element --}}
        <div class="w-full overflow-hidden column br-10px bg-light border-width-1px border-style-solid border-color-rgt-01">
          {{-- new --}}
            <div class="w-full row bg-primary primary-text align-center g-10px p-15px">
             <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <line x1="16" y1="2" x2="16" y2="21" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="2"></line>
    <polyline points="10 8 16 2 22 8" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polyline>
    <path d="m21,13h4c1.6569,0,3,1.3431,3,3v10c0,1.6569-1.3431,3-3,3H7c-1.6569,0-3-1.3431-3-3v-10c0-1.6569,1.3431-3,3-3h4" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></path>
  </g>
</svg>
                <span class="font-weight-800">Submit Proof</span>
            </div>
            @if (($free_settings->upgrade ?? 'off') == 'off')
            @if ($today_tasks >= ($free_settings->daily_tasks ?? 1))
                <div style="color:var(--primary);" class="w-full row align-center g-10px p-15px br-5px box-shadow font-weight-300 bg-primary-01">
              
<span>
You are currently on Free Package, which allows a maximum of {{ $free_settings->daily_tasks }} task{{ $free_settings->daily_tasks == 1 ? '' : 's' }} per day.
<br><br>
You have reached your daily task limit. Please try again tomorrow. Thank you for your understanding.</span>

</div>
            @else
                      {{-- new --}}
            <form action="{{ url('users/post/submit/task/proof/process') }}" enctype="multipart/form-data" method="POST" x-on:submit="
            PostRequest($event,$el,function(response){
            let data=JSON.parse(response);
            if(data.status == 'success'){
                Vitecss.navigate('{{ url('users/tasks') }}')
            }
            },null,'Submitting...')" class="w-full align-center column p-15px g-10px">
            <input type="hidden" name="id" value="{{ $task->id }}" class="inp input">
            <input type="hidden" name="_token" value="{{ @csrf_token() }}" class="inp input">

            <div style="color:rgb(71, 55, 13);" class="w-full row align-center g-10px p-15px br-5px box-shadow font-weight-300 bg-gold-transparent">
               <svg class="no-shrink" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 48 48">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt"><path d="M20.1049 7.15552L3.60955 34.5335C1.87754 37.4075 4.04293 41 7.50544 41H40.4946C43.9571 41 46.1225 37.4075 44.3905 34.5335L27.8966 7.15552C26.1646 4.28149 21.8369 4.28149 20.1049 7.15552Z" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M24 15V27" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M24 34C24.5523 34 25 33.5523 25 33C25 32.4477 24.5523 32 24 32C23.4477 32 23 32.4477 23 33C23 33.5523 23.4477 34 24 34Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square"></path></g>
</svg>
                Please read the guide & instructions above carefully before submitting your proof to avoid suspension of your account.
            </div>
              <label style="display:flex;flex-direction:column;align-items:center;justify-content:center;border:1px dashed var(--rgt-03)" class="w-full cont max-h-200px overflow-hidden column align-center br-10px justify-center p-15px border-width-1px border-style-dashed border-color-rgt-03 min-h-200px g-10px">
                {{-- new --}}
                <div class="p-10px border-width-1px border-style-solid border-color-rgt-10 h-40px w-40px br-5px column align-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor"><path opacity="0.4" d="M7.75 2C7.061 2 6.5 2.561 6.5 3.25C6.5 3.939 7.061 4.5 7.75 4.5C8.439 4.5 9 3.939 9 3.25C9 2.561 8.439 2 7.75 2Z" fill="currentColor"></path> <path opacity="0.4" d="M7.31249 13H2.23729C1.66699 13 1.15428 12.6836 0.897481 12.1743C0.640681 11.6655 0.692401 11.0654 1.0313 10.6079L3.794 6.87009C4.3663 6.09669 5.63377 6.09669 6.20607 6.87009L8.78719 10.3613C8.96789 10.6054 8.98248 10.9345 8.82528 11.1948L7.95418 12.6377C7.81848 12.8623 7.57519 13 7.31249 13Z" fill="currentColor"></path> <path d="M15.2734 15H6.72651C6.06241 15 5.46381 14.6318 5.16401 14.0386C4.86521 13.4463 4.9238 12.7471 5.3173 12.2134L9.58982 6.40191C10.2578 5.49571 11.7421 5.49571 12.4101 6.40191L16.6835 12.2139C17.0761 12.7481 17.1347 13.4478 16.8349 14.0396C16.5351 14.6319 15.9374 15 15.2734 15Z" fill="currentColor"></path></g>
</svg>
                </div>
                <span class="opacity-07">Upload Screenshot</span>
                <span>Drag image here or upload from your device</span>
                <input x-on:change="
                $el.closest('label').classList.remove('empty')
                PreviewPhoto($el,$el.closest('label'))" type="file" accept="image/*" class="display-none inp input required" name="screenshot">
              </label>
              <button class="post">Submit Proof</button>
            </form>
            @endif
          
            @else
            @if (Auth::guard('users')->user()->package)
            @if ($today_tasks >= json_decode(Auth::guard('users')->user()->package)->daily_tasks)
                  <div style="color:var(--primary);" class="w-full row align-center g-10px p-15px br-5px box-shadow font-weight-300 bg-primary-01">
              
<span>
  You are currently subscribed to the <span class="font-weight-700">{{ json_decode(Auth::guard('users')->user()->package)->package_name }}</span> package, which allows a maximum of <span class="font-weight-700">{{ json_decode(Auth::guard('users')->user()->package)->daily_tasks }}</span> task{{ json_decode(Auth::guard('users')->user()->package)->daily_tasks > 1 ? 's' : '' }} per day. You have reached your daily task limit. Please try again tomorrow to resume submitting tasks. Thank you for your understanding.
</span>

</div>
            @else
                      {{-- new --}}
          <form action="{{ url('users/post/submit/task/proof/process') }}" enctype="multipart/form-data" method="POST" x-on:submit="
            PostRequest($event,$el,function(response){
            let data=JSON.parse(response);
            if(data.status == 'success'){
                Vitecss.navigate('{{ url('users/tasks') }}')
            }
            },null,'Submitting...')" class="w-full align-center column p-15px g-10px">
            <input type="hidden" name="id" value="{{ $task->id }}" class="inp input">
            <input type="hidden" name="_token" value="{{ @csrf_token() }}" class="inp input">
             <div style="color:rgb(71, 55, 13);" class="w-full row align-center g-10px p-15px br-5px box-shadow font-weight-300 bg-gold-transparent">
               <svg class="no-shrink" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 48 48">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt"><path d="M20.1049 7.15552L3.60955 34.5335C1.87754 37.4075 4.04293 41 7.50544 41H40.4946C43.9571 41 46.1225 37.4075 44.3905 34.5335L27.8966 7.15552C26.1646 4.28149 21.8369 4.28149 20.1049 7.15552Z" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M24 15V27" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path> <path d="M24 34C24.5523 34 25 33.5523 25 33C25 32.4477 24.5523 32 24 32C23.4477 32 23 32.4477 23 33C23 33.5523 23.4477 34 24 34Z" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square"></path></g>
</svg>
                Please read the guide & instructions above carefully before submitting your proof to avoid suspension of your account.
            </div>
              <label style="display:flex;flex-direction:column;align-items:center;justify-content:center;border:1px dashed var(--rgt-03)" class="w-full cont max-h-200px overflow-hidden column align-center br-10px justify-center p-15px border-width-1px border-style-dashed border-color-rgt-03 min-h-200px g-10px">
                {{-- new --}}
                <div class="p-10px border-width-1px border-style-solid border-color-rgt-10 h-40px w-40px br-5px column align-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor"><path opacity="0.4" d="M7.75 2C7.061 2 6.5 2.561 6.5 3.25C6.5 3.939 7.061 4.5 7.75 4.5C8.439 4.5 9 3.939 9 3.25C9 2.561 8.439 2 7.75 2Z" fill="currentColor"></path> <path opacity="0.4" d="M7.31249 13H2.23729C1.66699 13 1.15428 12.6836 0.897481 12.1743C0.640681 11.6655 0.692401 11.0654 1.0313 10.6079L3.794 6.87009C4.3663 6.09669 5.63377 6.09669 6.20607 6.87009L8.78719 10.3613C8.96789 10.6054 8.98248 10.9345 8.82528 11.1948L7.95418 12.6377C7.81848 12.8623 7.57519 13 7.31249 13Z" fill="currentColor"></path> <path d="M15.2734 15H6.72651C6.06241 15 5.46381 14.6318 5.16401 14.0386C4.86521 13.4463 4.9238 12.7471 5.3173 12.2134L9.58982 6.40191C10.2578 5.49571 11.7421 5.49571 12.4101 6.40191L16.6835 12.2139C17.0761 12.7481 17.1347 13.4478 16.8349 14.0396C16.5351 14.6319 15.9374 15 15.2734 15Z" fill="currentColor"></path></g>
</svg>
                </div>
                <span class="opacity-07">Upload Screenshot</span>
                <span>Drag image here or upload from your device</span>
                <input x-on:change="
                $el.closest('label').classList.remove('empty')
                PreviewPhoto($el,$el.closest('label'))" type="file" accept="image/*" class="display-none inp input required" name="screenshot">
              </label>
              <button class="post">Submit Proof</button>
            </form>  
            @endif
          
            @else
            <div class="w-full align-center column p-15px g-10px">
                <div class="w-full br-5px box-shadow no-select p-15px">
                    You are required to upgrade your account to perform this task
                </div>
                <button x-on:click="Vitecss.navigate('{{ url('users/upgrade') }}')" style="font-size:0.8rem;" class="m-top-20px w-full no-select pc-pointer c-primary g-5px uppercase font-weight-700 bg-transparent br-5px p-10px row align-center justify-center border-width-1px border-style-solid border-color-primary">
               
                  CLICK HERE TO UPGRADE
                </button>
            </div>
            @endif
            @endif
        </div>
    </section>
@endsection