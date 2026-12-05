@extends('layout.users.app')
@section('title')
    Profile
@endsection
@section('main')
    <section class="w-full column g-10px">
        <div class="w-full bg-light column align-center g-10px p-15px br-10px box-shadow">
            <label style="color:#708090;" class="column h-70px w-70px no-shrink bg-primary-01 circle align-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 20 20">
  <g fill="currentColor">
    <circle cx="10" cy="5.5" r="2.5" fill="currentColor" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></circle>
    <path d="m14.664,16.455c.947-.221,1.469-1.303.991-2.15-1.114-1.973-3.227-3.305-5.655-3.305s-4.541,1.332-5.655,3.305c-.478.847.044,1.929.991,2.15,3.11.727,6.219.727,9.329,0Z" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" fill="currentColor"></path>
  </g>
</svg>
            </label>
            {{-- new --}}
            <span class="font-weight-800 font-size-1rem">
                {{ '@'.Auth::guard('users')->user()->username }}
            </span>
            <small class="c-dim">Member since {{ $date->format('M Y') }}</small>
        </div>
        {{-- new element --}}
        <div x-data="{ 
            Expand : true
         }" class="w-full column p-15px br-10px bg-light box-shadow">
           <div class="row w-full align-center space-between g-10px">
             <div class="row align-center g-5px w-full">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20">
  <g fill="currentColor">
    <path d="m10.125,11.167s3.167.688,5.214-.86c.706-.49,1.286-1.223,1.576-2.337.158-.692.258-1.359.354-2.004.148-.993.289-1.93.598-2.468.186-.323.176-.722-.024-1.036-.2-.313-.555-.489-.93-.458C3.722,3.158,2.022,16.75,2.007,16.887c-.062.549.331,1.044.88,1.107.038.004.077.006.114.006.502,0,.935-.376.992-.887.004-.037.151-1.192.682-2.802,1.634.375,3.085.574,4.34.574,1.731,0,3.113-.357,4.171-1.072.322-.217.6-.476.854-.757-3.002-.561-3.914-1.89-3.914-1.89Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
                </span>
                <span class="font-weight-800">Profile Details</span>
            </div>
            <span x-bind:style="Expand ? {
                'transform' : 'rotate(-180deg)'
            } : {
                'transform' : 'rotate(0deg)'

            }" class="transition-all" x-on:click="Expand = !Expand">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <path d="M21 8L12 17L3 8" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path>
  </g>
</svg>
            </span>
           </div>
            {{-- new --}}
            <form action="{{ url('users/post/update/profile/process') }}" method="POST" x-on:submit="PostRequest($event,$el,function(){

            },null,'Saving...')" x-bind:style="Expand ? {
                'max-height' : '500px',
            } : {
                'max-height' : '0',
            }" style="transition: all 0.5s linear;" action="" class="w-full overflow-hidden column g-10px">
                <span class="m-top-20px"></span>
                <input type="hidden" class="inp input" name="_token" value="{{ @csrf_token() }}">
                {{-- new input --}}
                <div class="column w-full g-5px">
                    <label>Email</label>
                    <div class="cont" style="height:40px">
                        <input readonly name="email" value="{{ Auth::guard('users')->user()->email }}" placeholder="Email address" type="email" class="inp input required">
                    </div>
                </div>
                 {{-- new input --}}
                <div class="column w-full g-5px">
                    <label>Phone</label>
                    <div class="cont" style="height:40px">
                        <input name="phone" value="{{ Auth::guard('users')->user()->phone }}" placeholder="Phone number" type="number" inputmode="numeric" class="inp input required">
                    </div>
                </div>

                {{-- post btn --}}
                <button class="post">Save changes</button>
                <small class="c-dim text-align-center">Email can't be changed &mdash; it is tied to your account.</small>
            </form>
        </div>
         {{-- new element --}}
        <div x-data="{ 
            Expand : false
         }" class="w-full column p-15px br-10px bg-light box-shadow">
           <div class="row w-full align-center space-between g-10px">
             <div class="row align-center g-5px w-full">
                <span>
                   <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 12 12">
  <g fill="currentColor">
    <path d="m8.25,6c-.414,0-.75-.336-.75-.75v-2.25c0-.827-.673-1.5-1.5-1.5s-1.5.673-1.5,1.5v2.25c0,.414-.336.75-.75.75s-.75-.336-.75-.75v-2.25c0-1.654,1.346-3,3-3s3,1.346,3,3v2.25c0,.414-.336.75-.75.75Z" fill="currentColor" stroke-width="0"></path>
    <path d="m9.25,4.5H2.75c-1.241,0-2.25,1.009-2.25,2.25v3c0,1.241,1.009,2.25,2.25,2.25h6.5c1.241,0,2.25-1.009,2.25-2.25v-3c0-1.241-1.009-2.25-2.25-2.25Zm-2.5,4.25c0,.414-.336.75-.75.75s-.75-.336-.75-.75v-1c0-.414.336-.75.75-.75s.75.336.75.75v1Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
                </span>
                <span class="font-weight-800">Security & Password</span>
            </div>
            <span x-bind:style="Expand ? {
                'transform' : 'rotate(-180deg)'
            } : {
                'transform' : 'rotate(0deg)'

            }" class="transition-all" x-on:click="Expand = !Expand">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <path d="M21 8L12 17L3 8" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path>
  </g>
</svg>
            </span>
           </div>
            {{-- new --}}
            <form action="{{ url('users/post/update/password/process') }}" method="POST" x-on:submit="PostRequest($event,$el,function(response){
                let data=JSON.parse(response);
                if(data.status == 'success'){
                    $el.reset();
                    Expand = false;
                }
            },null,'Updating...')" x-bind:style="Expand ? {
                'max-height' : '500px',
            } : {
                'max-height' : '0',
            }" style="transition: all 0.5s linear;" action="" class="w-full overflow-hidden column g-10px">
                <span class="m-top-20px"></span>
                <input type="hidden" class="inp input" name="_token" value="{{ @csrf_token() }}">
                
                 {{-- new input --}}
                <div class="column w-full g-5px">
                    <label>Current Password</label>
                    <div class="cont" style="height:40px">
                        <input name="current_password" placeholder="Enter current password" type="password" class="inp input required">
                    </div>
                </div>

                {{-- new input --}}
                <div class="column w-full g-5px">
                    <label>New Password</label>
                    <div class="cont" style="height:40px">
                        <input name="new_password" placeholder="Enter new password" type="password" class="inp input required">
                    </div>
                </div>

                {{-- new input --}}
                <div class="column w-full g-5px">
                    <label>Confirm Password</label>
                    <div class="cont" style="height:40px">
                        <input name="confirm_password" placeholder="Re-type new password" type="password" class="inp input required">
                    </div>
                </div>

                {{-- post btn --}}
                <button class="post">Update Password</button>
                <small class="c-dim text-align-center">At least 5 characters</small>
            </form>
        </div>

         {{-- new element --}}
        <div x-data="{ 
            Expand : false
         }" class="w-full column p-15px br-10px bg-light box-shadow">
           <div class="row w-full align-center space-between g-10px">
             <div class="row align-center g-5px w-full">
                <span>
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 32 32">
  <g fill="currentColor">
    <path d="m8.5,15h15c3.584,0,6.5-2.916,6.5-6.5s-2.916-6.5-6.5-6.5h-15c-3.584,0-6.5,2.916-6.5,6.5s2.916,6.5,6.5,6.5Zm0-11c2.481,0,4.5,2.019,4.5,4.5s-2.019,4.5-4.5,4.5-4.5-2.019-4.5-4.5,2.019-4.5,4.5-4.5Z" stroke-width="0" fill="currentColor"></path>
    <path d="m23.5,17h-15c-3.584,0-6.5,2.916-6.5,6.5s2.916,6.5,6.5,6.5h15c3.584,0,6.5-2.916,6.5-6.5s-2.916-6.5-6.5-6.5Zm0,11c-2.481,0-4.5-2.019-4.5-4.5s2.019-4.5,4.5-4.5,4.5,2.019,4.5,4.5-2.019,4.5-4.5,4.5Z" fill="currentColor" stroke-width="0"></path>
  </g>
</svg>
                </span>
                <span class="font-weight-800">Options & Preferences</span>
            </div>
            <span x-bind:style="Expand ? {
                'transform' : 'rotate(-180deg)'
            } : {
                'transform' : 'rotate(0deg)'

            }" class="transition-all" x-on:click="Expand = !Expand">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <path d="M21 8L12 17L3 8" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" stroke-linecap="square" fill="none"></path>
  </g>
</svg>
            </span>
           </div>
            {{-- new --}}
            <div x-bind:style="Expand ? {
                'max-height' : '500px',
            } : {
                'max-height' : '0',
            }" style="transition: all 0.5s linear;" action="" class="w-full overflow-hidden column g-10px">
               
                {{-- post btn --}}
                <button x-on:click="Tutorial = true;" style="background:linear-gradient(to right,var(--primary),var(--primary-light))" class="post">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M12.031,10.08c.388-.227,.62-.63,.62-1.08s-.232-.853-.62-1.08c0,0,0,0,0,0l-3.651-2.129c-.387-.226-.866-.226-1.252-.004-.387,.223-.627,.638-.627,1.084v4.259c0,.446,.24,.861,.627,1.084,.192,.11,.407,.166,.623,.166,.218,0,.436-.057,.63-.169l3.651-2.13Z" fill="currentColor"></path>
    <path d="M9,1c-.414,0-.75,.336-.75,.75s.336,.75,.75,.75c3.584,0,6.5,2.916,6.5,6.5s-2.916,6.5-6.5,6.5c-.414,0-.75,.336-.75,.75s.336,.75,.75,.75c4.411,0,8-3.589,8-8S13.411,1,9,1Z" fill="currentColor"></path>
    <path d="M3.343,13.596c-.293,.293-.293,.768,0,1.061,.293,.293,.768,.293,1.061,0,.293-.293,.293-.768,0-1.061s-.768-.293-1.061,0Z" fill="currentColor"></path>
    <circle cx="1.75" cy="9" r=".75" fill="currentColor"></circle>
    <path d="M3.343,3.343c-.293,.293-.293,.768,0,1.061s.768,.293,1.061,0,.293-.768,0-1.061c-.293-.293-.768-.293-1.061,0Z" fill="currentColor"></path>
    <path d="M6.513,15.005c-.383-.158-.821,.023-.98,.406-.159,.383,.023,.821,.406,.98,.383,.158,.821-.023,.98-.406s-.023-.822-.406-.98Z" fill="currentColor"></path>
    <path d="M2.015,11.082c-.383,.158-.564,.597-.406,.98,.159,.383,.597,.564,.98,.406,.383-.158,.564-.597,.406-.98-.159-.383-.597-.564-.98-.406Z" fill="currentColor"></path>
    <path d="M2.589,5.533c-.383-.159-.821,.023-.98,.406-.159,.383,.023,.822,.406,.98,.383,.158,.821-.023,.98-.406,.159-.383-.023-.821-.406-.98Z" fill="currentColor"></path>
    <path d="M6.513,2.995c.383-.158,.564-.597,.406-.98-.159-.383-.597-.564-.98-.406-.383,.159-.564,.597-.406,.98s.597,.564,.98,.406Z" fill="currentColor"></path>
  </g>
</svg>
                    Replay Tutorial
                </button>
                <small class="c-dim text-align-center">Take the onboarding walkthrough again</small>
        </div>
        </div>
    </section>
@endsection