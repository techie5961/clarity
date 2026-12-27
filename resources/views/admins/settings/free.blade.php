@extends('layout.admins.app')
@section('title')
    Upgrade Settings 
@endsection
@section('main')
       <section class="w-full column g-10">
        {{-- settings form --}}
        <form onsubmit="PostRequest(event,this)" action="{{ url('admins/post/free/settings/process') }}" class="w-full bg-light br-15px box-shadow column g-10 p-20px">
           {{-- title --}}
            <div class="row c-primary align-center g-10">
              
                <strong class="desc font-weight-900">Free Settings</strong>
            </div>
            <div style="border-color:var(--primary)" class="hr" vitecss-type="solid"></div>
            {{-- csrf token --}}
            <input type="hidden" name="_token" value="{{ @csrf_token() }}" class="inp input">
          
            {{-- new input --}}
            <div class="row align-center space-between g-5 w-full">
               <div class="column g-2">
                 <label>Enable upgrade</label>
                <small class="opacity-05">Temporarily enable or disable upgrade</small>
                </div> 
                <div class="toggle {{ ($settings->upgrade ?? 'off') == 'on' ? 'active' : '' }}">
                    <div onclick="MyFunc.ToggleBar(this,'upgrade')" class="child"></div>
                </div>
                <input type="hidden" name="upgrade" value="{{ $settings->tasks ?? 'off' }}" class="inp input">
            </div>
            {{-- new in
           
             {{-- new input --}}
            <div class="row align-center space-between g-5 w-full">
               <div class="column g-2">
                 <label>Perform Task</label>
                <small class="opacity-05">If turned on,Free users would be able to perform tasks and earn</small>
                </div> 
                <div class="toggle {{ ($settings->tasks ?? 'off') == 'on' ? 'active' : '' }}">
                    <div onclick="MyFunc.ToggleBar(this,'tasks')" class="child"></div>
                </div>
                <input type="hidden" name="tasks" value="{{ $settings->tasks ?? 'off' }}" class="inp input">
            </div>
            {{-- new input --}}
            <div class="row align-center space-between g-5 w-full">
               <div class="column g-2">
                 <label>Place withdrawal</label>
                <small class="opacity-05">If turned on,Free users would be able to place withdrawal</small>
                </div> 
                <div class="toggle {{ ($settings->withdrawal ?? 'off') == 'on' ? 'active' : '' }}">
                    <div onclick="MyFunc.ToggleBar(this,'withdrawal')" class="child"></div>
                </div>
                <input type="hidden" name="withdrawal" value="{{ $settings->withdrawal ?? 'off' }}" class="inp input">
            </div>
             {{-- new input --}}
            <div class="w-full column g-10px">
               <div class="column g-2px">
                 <label>Daily Task Limit</label>
                <small class="opacity-05">How many tasks maximum free users can perform daily</small>
                </div> 
              
                <div class="cont">
                <input placeholder="e.g 1" type="number" inputmode="numeric" name="daily_tasks" value="{{ $settings->daily_tasks ?? '' }}" class="inp required input">

                </div>
            </div>
            
           
           
            
            <button class="post">Save</button>
        </form>
    </section>
@endsection
@section('js')
    <script class="js">
        window.MyFunc = {
              ToggleBar : function(element,input_name){
                if(element.closest('.toggle').classList.contains('active')){
                    element.closest('.toggle').classList.remove('active');
                    element.closest('form').querySelector(`input[name=${input_name}]`).value='off';
                }else{
                    element.closest('.toggle').classList.add('active');
                    element.closest('form').querySelector(`input[name=${input_name}]`).value='on';
                }
            },
        }
    </script>
@endsection