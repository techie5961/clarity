@extends('layout.users.app')
@section('title')
 Manual deposit checkout
@endsection
@section('main')
    <section x-data="{ 
      Modal : false
     }" x-init="
     $watch('Modal', (value) => {
      if(value){
        document.body.classList.add('overflow-hidden');
      }else{
        document.body.classList.remove('overflow-hidden');

      }
     })
     " class="w-full column g-10px">
        <div class="w-full column g-10px p-15px bg-light br-15px border-width-1px border-style-solid border-color-rgt-01">
            <div style="background:linear-gradient(to bottom right,var(--primary-light),var(--primary));color:var(--primary-text);box-shadow:0 0 10px var(--primary-05)" class="h-50px m-x-auto br-10px column align-center justify-center w-50px">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 18 18">
  <g fill="currentColor">
    <path d="M17,5.75c0-1.517-1.233-2.75-2.75-2.75H3.75c-1.517,0-2.75,1.233-2.75,2.75v.75H17v-.75Z" fill="currentColor"></path>
    <path d="M1,12.25c0,1.517,1.233,2.75,2.75,2.75H14.25c1.517,0,2.75-1.233,2.75-2.75v-4.25H1v4.25Zm11.75-1.75h1c.414,0,.75,.336,.75,.75s-.336,.75-.75,.75h-1c-.414,0-.75-.336-.75-.75s.336-.75,.75-.75Zm-8.5,0h3c.414,0,.75,.336,.75,.75s-.336,.75-.75,.75h-3c-.414,0-.75-.336-.75-.75s.336-.75,.75-.75Z" fill="currentColor"></path>
  </g>
</svg>
            </div>
            {{-- new --}}
            <span class="text-align-center">Follow the steps below to complete your payment.</span>
            <span class="font-weight-800 uppercase opacity-07 m-top-10px">ACCOUNT DETAILS</span>
            <div class="w-full column br-15px border-width-1px border-style-solid border-color-rgt-01">
              {{-- new --}}
                <div x-data="{ 
                  Data : '{{ $trx->amount }}'
                 }" class="w-full p-15px column g-5px">
                    <span class="font-weight-800 font-size-07 opacity-07">AMOUNT TO PAY</span>
                    <div class="row align-center space-between g-10px">
                        <span class="font-weight-900" x-html="`&#8358;${FormatNumber(Data)}`"></span>
                        <div x-on:click="copy(Data,function(){
                          CreateNotify('success','Amount copied successfully')
                        })" class="w-fit font-weight-700 border-width-1px border-style-solid border-color-rgt-01 p-10px no-select p-y-5px c-rgt-07 br-10px row align-center g-5px">
                           <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 20 20">
  <g fill="currentColor">
    <path d="m13,7h2c1.105,0,2,.895,2,2v6c0,1.105-.895,2-2,2h-6c-1.105,0-2-.895-2-2v-2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
    <rect x="3" y="3" width="10" height="10" rx="2" ry="2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></rect>
  </g>
</svg>
                            Copy
                        </div>
                    </div>
                </div>
                <div class="hr" vitecss-type="solid"></div>
                 
                {{-- new --}}
                <div x-data="{ 
                  Data : '{{ $gateway_settings->manual_bank_details->account_number }}'
                 }" class="w-full p-15px column g-5px">
                    <span class="font-weight-800 font-size-07 opacity-07">ACCOUNT NUMBER</span>
                    <div class="row align-center space-between g-10px">
                        <span class="font-weight-900" x-html="`${Data}`"></span>
                        <div x-on:click="copy(Data,function(){
                          CreateNotify('success','Account number copied successfully')
                        })" class="w-fit font-weight-700 border-width-1px border-style-solid border-color-rgt-01 p-10px no-select p-y-5px c-rgt-07 br-10px row align-center g-5px">
                           <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 20 20">
  <g fill="currentColor">
    <path d="m13,7h2c1.105,0,2,.895,2,2v6c0,1.105-.895,2-2,2h-6c-1.105,0-2-.895-2-2v-2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
    <rect x="3" y="3" width="10" height="10" rx="2" ry="2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></rect>
  </g>
</svg>
                            Copy
                        </div>
                    </div>
                </div>
                <div class="hr" vitecss-type="solid"></div>

                {{-- new --}}
                <div x-data="{ 
                  Data : '{{ $gateway_settings->manual_bank_details->bank_name }}'
                 }" class="w-full p-15px column g-5px">
                    <span class="font-weight-800 font-size-07 opacity-07">BANK NAME</span>
                    <div class="row align-center space-between g-10px">
                        <span class="font-weight-900" x-html="`${Data}`"></span>
                        <div x-on:click="copy(Data,function(){
                          CreateNotify('success','Bank name copied successfully')
                        })" class="w-fit font-weight-700 border-width-1px border-style-solid border-color-rgt-01 p-10px no-select p-y-5px c-rgt-07 br-10px row align-center g-5px">
                           <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 20 20">
  <g fill="currentColor">
    <path d="m13,7h2c1.105,0,2,.895,2,2v6c0,1.105-.895,2-2,2h-6c-1.105,0-2-.895-2-2v-2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
    <rect x="3" y="3" width="10" height="10" rx="2" ry="2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></rect>
  </g>
</svg>
                            Copy
                        </div>
                    </div>
                </div>
                <div class="hr" vitecss-type="solid"></div>
                 {{-- new --}}
                <div x-data="{ 
                  Data : '{{ $gateway_settings->manual_bank_details->account_name }}'
                 }" class="w-full p-15px column g-5px">
                    <span class="font-weight-800 font-size-07 opacity-07">ACCOUNT NAME</span>
                    <div class="row align-center space-between g-10px">
                        <span class="font-weight-900" x-html="`${Data}`"></span>
                        <div x-on:click="copy(Data,function(){
                          CreateNotify('success','Account name copied successfully')
                        })" class="w-fit font-weight-700 border-width-1px border-style-solid border-color-rgt-01 p-10px no-select p-y-5px c-rgt-07 br-10px row align-center g-5px">
                           <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 20 20">
  <g fill="currentColor">
    <path d="m13,7h2c1.105,0,2,.895,2,2v6c0,1.105-.895,2-2,2h-6c-1.105,0-2-.895-2-2v-2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
    <rect x="3" y="3" width="10" height="10" rx="2" ry="2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></rect>
  </g>
</svg>
                            Copy
                        </div>
                    </div>
                </div>

                
            </div>

            {{-- i have paid btn --}}
            <button x-on:click="Modal= true;" style="background:linear-gradient(to right,var(--primary-light),var(--primary));color:var(--primary-text);" class="h-50px w-full border-none font-weight-900 m-top-20px row g-5px br-10px align-center justify-center no-select">
           <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor" stroke-linejoin="miter" stroke-linecap="butt">
    <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></circle>
    <polyline points="7 13 10 16 17 8" fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="10" stroke-width="2"></polyline>
  </g>
</svg>
              I have paid
            </button>
            <div class="hr" vitecss-type="solid"></div>
            <small class="text-align-center">After a successfull transfer, click <strong>"I have paid"</strong> &mdash; to complete your deposit</small>
        </div>

        {{-- modal --}}
        <section x-on:click="Modal = false" x-show="Modal" x-transition:enter-start="fade-enter" x-transition:enter-end="fade-enter-end" x-transition:leave-start="fade-leave" x-transition:leave-end="fade-leave-end" class="pos-fixed inset-0 z-index-5000 bg-black-transparent column transition-all align-center p-20px">
          <div x-on:click.stop="" x-show="Modal" x-transition:enter-start="top-enter" x-transition:enter-end="top-enter-end" x-transition:leave-start="top-leave" x-transition:leave-end="top-leave-end" class="w-full max-w-500px br-15px column g-10px bg-light transition-all p-15px">
            <strong class="font-weight-900 font-size-1rem">Proof of payment</strong>
            <form action="{{ url('users/post/manual/deposit/process') }}" method="POST" x-on:submit="PostRequest($event,$el,function(response){
              let data=JSON.parse(response);
              if(data.status == 'success'){
                Modal = false;
                Vitecss.navigate('{{ url('users/transactions') }}');
              }
            },null,'Verifying....')" class="w-full column g-10px">
            <input type="hidden" class="inp input" name="_token" value="{{ @csrf_token() }}">
            <input type="hidden" class="inp input" name="id" value="{{ $trx->id }}">
            {{-- new input --}}
            <div class="w-full column g-5px">
              <label>Account name</label>
              <div class="cont">
                <input type="text" name="account_name" placeholder="Enter name on account used in making transfer" class="inp input required">
              </div>
            </div>
              {{-- new input --}}
            <div class="w-full column g-5px">
              <label>Payment receipt</label>
              <label style="height:150px;display:flex;flex-direction:column;align-items:center;gap:10px;justify-content:center;" class="cont">
                <input x-on:change="PreviewPhoto($el,$el.closest('label'))" name="payment_receipt" type="file" class="inp display-none input required">
                <span>Tap to select image</span>
                <span>JPG, PNG (MAX: 5MB)</span>
              </label>
            </div>
            <button class="post">Verify Payment</button>
            <div class="hr" vitecss-type="dotted"></div>
            <small class="opacity-07 text-align-center">
Warning: Submitting fake payment proof may result in permanent account suspension or the deduction of your account balance.
            </small>
            </form>
          </div>
        </section>
    </section>
@endsection