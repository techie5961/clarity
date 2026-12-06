@extends('layout.users.app')
@section('title')
    Upgrade
@endsection
@section('main')
    <section class="w-full column g-10px">
        <strong class="desc font-weight-900">Activate your account</strong>
        <span class="opacity-07 m-bottom-20px">Select a package below to complete your one-time activation to perform tasks and unlock all platform features instantly.</span>
   @if (!$packages->isEmpty())
        <div style="grid-template-columns:repeat(auto-fit,minmax(min(300px,100%),1fr))" class="grid place-center w-full g-10px">
 @foreach ($packages as $data)
           <div class="w-full column p-15px br-15px g-10px bg-light border-width-1px border-style-solid border-color-rgt-01">
            <div style="background:linear-gradient(to bottom right,var(--primary),var(--primary-light));color:var(--primary-text)" class="w-full column p-15px align-center text-align-center g-5px br-15px">
            <strong class="font-weight-700 uppercase ">{{ $data->package_name }}</strong>
            <small class="opacity-07">One-Time Fee</small>
            <strong class="font-weight-900 font-size-1rem">&#8358;{{ number_format($data->package_cost,2) }}</strong>
            </div>
            <div class="w-full column g-5px p-15px br-15px bg-primary-005 border-width-1px border-style-solid border-color-primary-01">
               {{-- new row --}}
                <div class="row align-center g-5px">
                    <i class="c-green row h-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m12,1C5.935,1,1,5.935,1,12s4.935,11,11,11,11-4.935,11-11S18.065,1,12,1Zm-1.951,16.463l-4.463-4.463,1.414-1.414,2.951,2.951,6.955-7.948,1.505,1.317-8.362,9.557Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
                    </i>
                    <span class="block h-fit">Perform maximum of {{ number_format($data->daily_tasks) }} tasks daily</span>
                </div>
                 {{-- new row --}}
                <div class="row align-center g-5px">
                    <i class="c-green row h-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m12,1C5.935,1,1,5.935,1,12s4.935,11,11,11,11-4.935,11-11S18.065,1,12,1Zm-1.951,16.463l-4.463-4.463,1.414-1.414,2.951,2.951,6.955-7.948,1.505,1.317-8.362,9.557Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
                    </i>
                    <span class="block h-fit">Enjoy instant wallet withdrawals</span>
                </div>
                 {{-- new row --}}
                <div class="row align-center g-5px">
                    <i class="c-green row h-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m12,1C5.935,1,1,5.935,1,12s4.935,11,11,11,11-4.935,11-11S18.065,1,12,1Zm-1.951,16.463l-4.463-4.463,1.414-1.414,2.951,2.951,6.955-7.948,1.505,1.317-8.362,9.557Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
                    </i>
                    <span class="block h-fit">Earn affiliate bonuses for every referral</span>
                </div>
                 {{-- new row --}}
                <div class="row align-center g-5px">
                    <i class="c-green row h-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m12,1C5.935,1,1,5.935,1,12s4.935,11,11,11,11-4.935,11-11S18.065,1,12,1Zm-1.951,16.463l-4.463-4.463,1.414-1.414,2.951,2.951,6.955-7.948,1.505,1.317-8.362,9.557Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
                    </i>
                    <span class="block h-fit">A &#8358;{{ number_format($data->earning_per_ref) }} bonus paid to your upline</span>
                </div>
            </div>
            <button x-data="{ 
                Activating : false
             }" x-on:click="
             Activating = true;
            document.body.classList.add('no-pointer');
            SendPostRequest('{{ url('users/post/activate/package/process') }}',{
                '_token' : '{{ @csrf_token() }}',
                'id' : '{{ $data->id }}'
            },function(response,error){
                Activating = false;
                document.body.classList.remove('no-pointer');
                if(error){
                    CreateNotify('error',error);
                    return;
                }
                let data=JSON.parse(response);
                CreateNotify(data.status,data.message);
                if(data.status == 'success'){
                    Vitecss.navigate('{{ url('users/dashboard') }}');
                }
                if(data.action){
                    Vitecss.navigate(data.action);
                }
            });
            " style="background:var(--primary);color:var(--primary-text)" class="p-10px pc-pointer row align-center g-5px br-10px h-40px m-left-auto border-none">
           <div x-show="!Activating" class="row align-center g-5px">
               <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 20 20">
  <g fill="currentColor">
    <path d="m17.999,10c0-1.097-.567-2.113-1.465-2.707.215-1.054-.103-2.174-.878-2.95-.775-.776-1.896-1.094-2.95-.878-.593-.897-1.609-1.464-2.706-1.464s-2.113.567-2.706,1.464c-1.053-.216-2.174.102-2.95.878s-1.093,1.896-.878,2.949c-.897.593-1.465,1.61-1.465,2.707s.567,2.113,1.465,2.707c-.215,1.054.103,2.174.878,2.95s1.898,1.092,2.95.878c.593.897,1.609,1.464,2.706,1.464s2.113-.568,2.706-1.465c1.059.214,2.176-.103,2.95-.878.776-.776,1.094-1.896.878-2.95.897-.593,1.465-1.609,1.465-2.707Zm-4.218-1.875l-4,5c-.178.222-.442.358-.726.374-.019,0-.037.001-.056.001-.265,0-.52-.105-.707-.293l-2-2c-.391-.391-.391-1.023,0-1.414s1.023-.391,1.414,0l1.21,1.21,3.302-4.127c.347-.43.975-.502,1.406-.156.431.345.501.974.156,1.405Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
                Activate Package
           </div>
            <div x-show="Activating" class="row align-center g-5px">
              <?xml version="1.0" encoding="utf-8"?><svg height="18" width="18" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 2400 2400" xml:space="preserve"><g stroke-width="200" stroke-linecap="round" stroke="currentColor" fill="none" id="spinner"><line x1="1200" y1="600" x2="1200" y2="100"/><line opacity="0.5" x1="1200" y1="2300" x2="1200" y2="1800"/><line opacity="0.917" x1="900" y1="680.4" x2="650" y2="247.4"/><line opacity="0.417" x1="1750" y1="2152.6" x2="1500" y2="1719.6"/><line opacity="0.833" x1="680.4" y1="900" x2="247.4" y2="650"/><line opacity="0.333" x1="2152.6" y1="1750" x2="1719.6" y2="1500"/><line opacity="0.75" x1="600" y1="1200" x2="100" y2="1200"/><line opacity="0.25" x1="2300" y1="1200" x2="1800" y2="1200"/><line opacity="0.667" x1="680.4" y1="1500" x2="247.4" y2="1750"/><line opacity="0.167" x1="2152.6" y1="650" x2="1719.6" y2="900"/><line opacity="0.583" x1="900" y1="1719.6" x2="650" y2="2152.6"/><line opacity="0.083" x1="1750" y1="247.4" x2="1500" y2="680.4"/><animateTransform attributeName="transform" attributeType="XML" type="rotate" keyTimes="0;0.08333;0.16667;0.25;0.33333;0.41667;0.5;0.58333;0.66667;0.75;0.83333;0.91667" values="0 1199 1199;30 1199 1199;60 1199 1199;90 1199 1199;120 1199 1199;150 1199 1199;180 1199 1199;210 1199 1199;240 1199 1199;270 1199 1199;300 1199 1199;330 1199 1199" dur="0.83333s" begin="0s" repeatCount="indefinite" calcMode="discrete"/></g></svg>

                Activating...
           </div>
            </button>
          <div class="hr" vitecss-type="dotted"></div>
          <small class="text-align-center c-dim">Instant activation, 100% secured and encrypted</small>
           </div>
       @endforeach
        </div>
      
   @endif
  
    </section>
@endsection