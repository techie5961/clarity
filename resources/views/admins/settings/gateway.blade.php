@extends('layout.admins.app')
@section('title')
    Gateway Settings
@endsection
@section('main')

    <section x-data="{ 
        deposit_gateway : '{{ $gateway_settings->deposit_gateway }}',
        withdrawal_gateway : '{{ $gateway_settings->withdrawal_gateway }}',
        IPAdress : '{{ $server_ip->ip_address }}',
        LastUpdated : '{{ $last_updated }}',
        Copied : false,
        Refreshing : false
     }" class="w-full column g-10px">
     <div class="w-full bg-light br-10px g-10px column p-15px box-shadow">
        <span>SERVER IP ( For gateway IP whitelisting )</span>
        <div class="w-full h-50px border-color-rgt-01 row align-center space-between br-10px border-width-1px border-style-solid g-10px">
            <span class="row w-full h-full align-center p-10px" x-text="IPAdress"></span>
            <div x-on:click="
            $el.classList.add('no-pointer')
            copy(IPAdress,function(){
                Copied = true;
                setTimeout(() => {
                    $el.classList.remove('no-pointer');
                    Copied = false;
                }, 2000);
            })
            " class="h-30px br-10px m-right-10px w-30px bg-primary primary-text column align-center no-shrink justify-center">
                <svg x-show="!Copied" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 20 20">
  <g fill="currentColor">
    <path d="m13,7h2c1.105,0,2,.895,2,2v6c0,1.105-.895,2-2,2h-6c-1.105,0-2-.895-2-2v-2" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
    <rect x="3" y="3" width="10" height="10" rx="2" ry="2" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" fill="currentColor"></rect>
  </g>
</svg>
<svg x-show="Copied" xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24">
  <g fill="currentColor">
    <path d="m12,1C5.935,1,1,5.935,1,12s4.935,11,11,11,11-4.935,11-11S18.065,1,12,1Zm-1.951,16.463l-4.463-4.463,1.414-1.414,2.951,2.951,6.955-7.948,1.505,1.317-8.362,9.557Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
            </div>

        </div>
        <small class="c-dim">Last Updated: <span x-text="LastUpdated"></span></small>
        <div x-on:click="
        Refreshing = true;
        SendGetRequest('{{ url('admins/get/refresh/ip/address/process') }}',null,function(response,error){
            let data = JSON.parse(response);
            CreateNotify(data.status,data.message);
            if(data.status == 'success'){
                IPAdress= data.ip_address;
                LastUpdated = 'Just now';
            }

            Refreshing = false;
        })
        " x-text="Refreshing ? 'Refreshing....' : 'refresh'" x-bind:class="Refreshing ? 'no-pointer' : ''" class="w-full br-10px row align-center justify-center uppercase m-top-20px p-10px h-50px bg-primary primary-text no-select pointer">
        </div>
        <div class="hr" style="border-color:var(--primary)" vitecss-type="dotted"></div>
        <small class="opacity-07 text-align-center">Important Notice: Before whitelisting an IP address on any payment gateway, please ensure that you refresh your IP address to obtain the latest address. This helps prevent IP-related connection and authentication issues.</small>
     </div>
        <form action="{{ url('admins/post/gateway/settings/process') }}" method="POST" x-on:submit="PostRequest($event,$el,function(){

        },null,'Saving....')" class="w-full column br-10px g-10px p-15px bg-light box-shadow">
            <strong class="desc font-weight-900 c-primary">Gateway Settings</strong>
            <div class="hr" vitecss-type="solid" style="border-color:var(--primary)"></div>
            <input type="hidden" name="_token" value="{{ @csrf_token() }}" class="inp input">
            {{-- new input --}}
            <div class="column g-5px w-full">
                <label>Deposit gateway</label>
                <div class="cont">
                    <select x-model="deposit_gateway" name="deposit_gateway" class="inp input required">
                        <option value="manual">Manual</option>
                        <option value="korapay">Korapay</option>
                        <option value="flutterwave">Flutterwave</option>
                    </select>
                </div>
            </div>
              {{-- new input --}}
            <div class="column g-5px w-full">
                <label>Withdrawal gateway</label>
                <div class="cont">
                    <select x-model="withdrawal_gateway" name="withdrawal_gateway" class="inp input required">
                        <option value="manual">Manual</option>
                        <option value="korapay">Korapay</option>
                        <option value="flutterwave">Flutterwave</option>
                    </select>
                </div>
            </div>
            <div class="row no-select m-top-20px w-full align-center g-10px">
                <div class="hr" vitecss-type="solid"></div>
                <span class="ws-nowrap uppercase">Manual deposit details</span>
            </div>
              {{-- new input --}}
            <div class="column g-5px w-full">
                <label>Account number</label>
                <div class="cont">
                    <input value="{{ $gateway_settings->manual_bank_details->account_number ?? '' }}" type="number" inputmode="numeric" name="account_number" placeholder="Enter 10-Digits account number" class="inp input required">
                </div>
            </div>
              {{-- new input --}}
            <div class="column g-5px w-full">
                <label>Bank Name</label>
                <div class="cont">
                    <input value="{{ $gateway_settings->manual_bank_details->bank_name ?? '' }}" type="text" name="bank_name" placeholder="Enter bank name" class="inp input required">
                </div>
            </div>
            {{-- new input --}}
            <div class="column g-5px w-full">
                <label>Account Name</label>
                <div class="cont">
                    <input value="{{ $gateway_settings->manual_bank_details->account_name ?? '' }}" type="text" name="account_name" placeholder="Enter bank name" class="inp input required">
                </div>
            </div>
            <button class="post">Save</button>
        </form>
    </section>
@endsection