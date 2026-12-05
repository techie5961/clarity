@extends('layout.users.auth')
@section('title')
    Register
@endsection
@section('main')
     {{-- logo --}}
            <div class="w-full max-w-500px column g-10px align-center text-center p-20px">
               <div class="h-70px w-70px no-shrink no-select column align-center justify-center g-10px bg-light br-10px">
                 <img onclick="window.location.href='{{ url('/') }}'" style="width:50%;" src="{{ asset(config('settings.logo')) }}" alt="Site Logo">
        </div>  
                {{-- new --}}
           <strong class="font-size-1-5rem font-weight-900">Create Account</strong>
           <span class="opacity-05 font-weight-300">Start earning immediately. No KYC required.</span>
             
            </div>
        <form x-data="{ 
            Checked : false,
            // notify
            Notify : {
                Status : '',
                Message : ''
            }
         }" class="w-full br-20px max-w-500px p-20px column g-10px bg-light border-width-1px border-style-solid border-color-rgt-01" action="{{ url('users/post/register/process') }}" method="POST" 
         x-on:submit="
          Notify.Status = '';
         Notify.Message = '';
         PostRequest($event,$el,function(response,error){
           
                let data=JSON.parse(response);
                Notify.Status = data.status;
                Notify.Message = data.message;
                $refs.Notify.scrollIntoView({
                    behavior : 'smooth'
                });
                if(data.status == 'success'){
                    window.location.href='{{ url('users/login') }}'
                }
            },true,'Creating Account...')">
            {{-- notify --}}
            <div x-ref="Notify" x-show="Notify.Status != ''" x-bind:style="Notify.Status == 'error' ? {
                'background' : 'rgba(255,0,0,0.1)',
                'color' : 'rgb(255,0,0)'
            } : (Notify.Status == 'success' ? {
                'background' : 'rgba(76, 175, 80,0.1)',
                'color' : 'rgb(76, 175, 80)',
            } : {
                'background' : 'var(--primary-01)',
                'color' : 'var(--primary)',
            })" class="w-full row g-5px p-10px br-10px">
          
                <span x-text="Notify.Message"></span>
            </div>
            
            </div>
         
           
       {{-- csrf token --}}
       <input type="hidden" name="_token" value="{{ @csrf_token() }}" class="inp input">


          {{-- new input --}}
        <div class="column g-5px w-full">
            <label>Username</label>
            <div class="cont w-full">
                <i class=" h-full perfect-square column align-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <circle cx="9" cy="4.5" r="2.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></circle>
    <path d="M13.762,15.516c.86-.271,1.312-1.221,.947-2.045-.97-2.191-3.159-3.721-5.709-3.721s-4.739,1.53-5.709,3.721c-.365,.825,.087,1.774,.947,2.045,1.225,.386,2.846,.734,4.762,.734s3.537-.348,4.762-.734Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
  </g>
</svg>
                </i>
                <input name="username"  placeholder="e.g djames10" type="text" class="inp input required">
            </div>
        </div>

        {{-- new input --}}
        <div class="column g-5px w-full">
            <label>Email Address</label>
            <div class="cont w-full">
  <i class=" h-full perfect-square column align-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <polyline points="2 8 12 13 22 8" fill="none" stroke="currentColor" stroke-miterlimit="10" stroke-width="2"></polyline>
    <rect x="2" y="4" width="20" height="16" rx="2" ry="2" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></rect>
  </g>
</svg>
                </i>
                <input name="email"  placeholder="name@example.com" type="email" class="inp input required">
            </div>
        </div>
         {{-- new input --}}
        <div class="column g-5px w-full">
            <label>Phone Number</label>
            <div class="cont w-full">
  <i class=" h-full perfect-square column align-center justify-center">
                 <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
  <g fill="currentColor"><path d="M2.95406 3.91886L3 3H9L10.5 8.5L8.5 10.5C9.11552 12.9621 11.0379 14.8845 13.5 15.5L15.5 13.5L21 15V21C11.0174 22.0508 2.4528 13.9441 2.95406 3.91886Z" stroke="currentColor" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M2.95406 3.91886L3 3H9L10.5 8.5L8.5 10.5C9.11552 12.9621 11.0379 14.8845 13.5 15.5L15.5 13.5L21 15V21C11.0174 22.0508 2.4528 13.9441 2.95406 3.91886Z" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M2.95406 3.91886L3 3H9L10.5 8.5L8.5 10.5C9.11552 12.9621 11.0379 14.8845 13.5 15.5L15.5 13.5L21 15V21C11.0174 22.0508 2.4528 13.9441 2.95406 3.91886Z" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-linecap="square" fill="none"></path> <path d="M2.95406 3.91886L3 3H9L10.5 8.5L8.5 10.5C9.11552 12.9621 11.0379 14.8845 13.5 15.5L15.5 13.5L21 15V21C11.0174 22.0508 2.4528 13.9441 2.95406 3.91886Z" stroke="currentColor" stroke-opacity="0.2" stroke-width="2" stroke-linecap="square" fill="none"></path></g>
</svg>
                </i>
                <input name="phone"  placeholder="07012345678" type="number" class="inp input required">
            </div>
        </div>
        
         {{-- new input --}}
        <div class="column g-5px w-full">
            <label>Password</label>
            <div class="cont w-full">
  <i class=" h-full perfect-square column align-center justify-center">
                   <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M5.75,8.25v-3.25c0-1.795,1.455-3.25,3.25-3.25h0c1.795,0,3.25,1.455,3.25,3.25v3.25" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
    <line x1="9" y1="11.75" x2="9" y2="12.75" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></line>
    <rect x="3.25" y="8.25" width="11.5" height="8" rx="2" ry="2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></rect>
  </g>
</svg>
                </i>
                <input name="password"  placeholder="At least 5 characters" type="password" class="inp input required">
            </div>
        </div>
         {{-- new input --}}
        <div class="column g-5px w-full">
            <label>Referral Code <span class="opacity-07 font-weight-300">(Optional)</span></label>
            <div class="cont w-full">
  <i class=" h-full perfect-square column align-center justify-center">
                   <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
  <g fill="currentColor">
    <circle cx="6.75" cy="7.563" r=".75" fill="currentColor" data-stroke="none" stroke="none"></circle>
    <circle cx="6.75" cy="10.437" r=".75" fill="currentColor" data-stroke="none" stroke="none"></circle>
    <path d="M14.25,3.75h-6c0,.828-.672,1.5-1.5,1.5s-1.5-.672-1.5-1.5h-1.5c-1.105,0-2,.896-2,2v6.5c0,1.104,.895,2,2,2h1.5c0-.828,.672-1.5,1.5-1.5s1.5,.672,1.5,1.5h6c1.105,0,2-.896,2-2V5.75c0-1.104-.895-2-2-2Z" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
  </g>
</svg>
                </i>
                <input value="{{ $ref }}" name="referral_code"  placeholder="Invite code" type="text" class="inp input">
            </div>
        </div>
       
       
        {{-- submit btn --}}
        <button class="post">
            
            Create Account
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20">
  <g fill="currentColor">
    <line x1="3" y1="10" x2="17" y2="10" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></line>
    <polyline points="12 15 17 10 12 5" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></polyline>
  </g>
</svg>
        </button>
        <small class="opacity-07 text-align-center font-weight-300">
            Free sign up &bull; One time activation to unlock tasks & incredible rewards.
        </small>
           <div class="hr" vitecss-type="solid"></div>
          {{-- new row --}}
          <div class="text-center m-bottom-20 w-full">
            Already have an account? <a onclick="Vitecss.navigate('{{ url('login') }}')" class="pc-pointer font-weight-600 no-u c-primary no-select">Login</a>
          </div>
        </form>
    
@endsection
