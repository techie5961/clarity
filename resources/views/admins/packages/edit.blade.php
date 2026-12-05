@extends('layout.admins.app')
@section('title')
    Edit Package
@endsection
@section('main')
    <section class="w-full column g-10px">
        <form action="{{ url('admins/post/edit/package/process') }}" method="POST" x-on:submit="PostRequest($event,$el,function(response){
            let data=JSON.parse(response);
            if(data.status == 'success'){
                window.location.href='{{ url('admins/packages/manage') }}'
            }
        },null,'Saving....')" class="w-full column g-10px bg-light br-15px p-15px box-shadow">
            <strong class="font-weight-900 c-primary font-size-1-3rem">Edit Package</strong>
            <div class="hr" style="border-color:var(--primary)" vitecss-type="solid"></div>
            <input type="hidden" class="inp input" name="_token" value="{{ @csrf_token() }}">
            <input type="hidden" class="inp input" name="id" value="{{ $package->id }}">
            {{-- new input --}}
            <div class="w-full column g-5px">
              <div class="column w-full">
                  <label>Package Name</label>
                <small class="opacity-07">Display name of the package</small>
              </div>
                <div class="cont">
                    <input value="{{ $package->package_name }}" type="text" placeholder="Enter package name" class="inp input required" name="package_name">
                </div>
            </div>
            {{-- new input --}}
            <div class="w-full column g-5px">
              <div class="column w-full">
                <label>Package Cost</label>
                <small class="opacity-07">Cost of package activation</small>
              </div>
                <div class="cont">
                    <input value="{{ $package->package_cost }}" type="number" inputmode="numeric" placeholder="Enter package cost" class="inp input required" name="package_cost">
                </div>
            </div>
             {{-- new input --}}
            <div class="w-full column g-5px">
              <div class="column w-full">
                <label>Earning per Ref</label>
                <small class="opacity-07">Amount paid to the upline after activation</small>
              </div>
                <div class="cont">
                    <input value="{{ $package->earning_per_ref }}" type="number" inputmode="numeric" placeholder="Enter earning per ref" class="inp input required" name="earning_per_ref">
                </div>
            </div>
              {{-- new input --}}
            <div class="w-full column g-5px">
              <div class="column w-full">
                <label>Daily Tasks</label>
                <small class="opacity-07">Maximum amount of task users on this package can perform daily</small>
              </div>
                <div class="cont">
                    <input value="{{ $package->daily_tasks }}" type="number" inputmode="numeric" placeholder="Enter daily tasks amount" class="inp input required" name="daily_tasks">
                </div>
            </div>

            <button class="post">Save</button>
        </form>
    </section>
@endsection