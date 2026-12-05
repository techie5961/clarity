@extends('layout.admins.app')
@section('title')
    Manage Categories
@endsection
@section('main')
    <section class="w-full column g-10">
       
       @if ($categories->isEmpty())
           @include('components.utilities',[
            'empty' => true,
            'text' => 'No Category Found'
           ])
       @else
        {{-- analytic --}}
        <div style="border:1px solid var(--rgt-01)" class="analytic br-primary bg-light w-full p-20 row g-10">
            <div style="border:1px solid #4caf50;color:#4caf50;background:rgba(0,255,0,0.1)" class="h-50 br-5 no-shrink perfect-square column align-center justify-center g-10">
<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 32 32">
  <g fill="currentColor">
    <path d="m26,2H6c-2.206,0-4,1.794-4,4v20c0,2.206,1.794,4,4,4h20c2.206,0,4-1.794,4-4V6c0-2.206-1.794-4-4-4Zm-5,16l-5-4-5,4V4h10v14Z" stroke-width="0" fill="currentColor"></path>
  </g>
</svg>
            </div>
            <div class="column g-5">
                <span>Total Categories</span>
                <strong class="desc font-weight-900">{{ number_format($total) }}</strong>
            </div>
        </div>
        {{-- loop --}}
          <div class="grid pc-grid-2 place-center g-10 w-full">
              @foreach ($categories as $data)
            <div style="border:1px solid var(--rgt-01)" class="w-full br-primary bg-light p-15px column g-5px">
                {{-- new row --}}
                <div style="border-bottom:1px dashed var(--rgt-01);padding-bottom:10px;" class="row align-center g-10 w-full space-between">
                    <div class="column g-5">
                        <div class="row align-center g-5px">
                            <img src="{{ asset('tasks/categories/'.$data->icon.'') }}" alt="" class="h-40px no-select no-shrink">
                        <div style="background:var(--primary-01)" class="p-5 w-fit p-x-10 br-5">{{ $data->uniqid }}</div>

                        </div>
                        <strong class="font-1 font-weight-900">{{ $data->name }}</strong>
                        
                    </div>
                    <div class="status {{ $data->status == 'active' ? 'green' : 'gold' }}">{{ $data->status }}</div>
                </div>
                {{-- new row --}}
                   <div class="row align-center g-5px">
                        <small>Platform :</small>
                        <strong>{{ $data->platform }}</strong>
                    </div>
                    {{-- new row --}}
                      <div class="row align-center g-5px">
                        <small>Category Cost :</small>
                        <strong>&#8358;{{ number_format($data->cost,2) }}</strong>
                    </div>
                    {{-- new row --}}
                      <div class="row align-center g-5px">
                        <small>Category Earning :</small>
                        <strong>&#8358;{{ number_format($data->earning,2) }}</strong>
                    </div>
                      {{-- new row --}}
                      <div class="row align-center g-5px">
                        <small>Added :</small>
                        <strong>{{ $data->frame }}</strong>
                    </div>
                    
                
              
                    {{-- new row --}}
                    <div class="row m-top-20px align-center g-10px space-between">
                        <button onclick="window.location.href='{{ url('admins/task/categories/edit?id='.$data->id.'') }}'" class="btn-green-3d">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="CurrentColor" height="20" width="20"><path d="M224,128v80a16,16,0,0,1-16,16H48a16,16,0,0,1-16-16V48A16,16,0,0,1,48,32h80a8,8,0,0,1,0,16H48V208H208V128a8,8,0,0,1,16,0Zm5.66-58.34-96,96A8,8,0,0,1,128,168H96a8,8,0,0,1-8-8V128a8,8,0,0,1,2.34-5.66l96-96a8,8,0,0,1,11.32,0l32,32A8,8,0,0,1,229.66,69.66Zm-17-5.66L192,43.31,179.31,56,200,76.69Z"></path></svg>
                             Edit
                        </button>
                        <button onclick="DeletePrompt('{{ url('admins/task/categories/delete?id='.$data->id.'') }}')" class="btn-red-3d">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="CurrentColor" height="20" width="20"><path d="M216,48H176V40a24,24,0,0,0-24-24H104A24,24,0,0,0,80,40v8H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM112,168a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm48,0a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm0-120H96V40a8,8,0,0,1,8-8h48a8,8,0,0,1,8,8Z"></path></svg>
                              Delete
                        </button>
                    </div>
            </div>
        @endforeach
          </div>
       @endif

    </section>
<section onclick="this.classList.remove('active')" class="modal delete">
    <div onclick="event.stopPropagation()" class="child align-center text-center">
        <div class="w-50 circle perfect-square align-center g-10 justify-center column no-shrink bg-red c-white no-select">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" fill="CurrentColor" height="30" width="30"><path d="M216,48H176V40a24,24,0,0,0-24-24H104A24,24,0,0,0,80,40v8H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM112,168a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm48,0a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm0-120H96V40a8,8,0,0,1,8-8h48a8,8,0,0,1,8,8Z"></path></svg>
        </div>
        <strong class="font-1">Delete this category</strong>
        <span>Are you sure you want to delete this task category? this action cannot be undone</span>
        <small class="c-red">All tasks already posted under this category won't be affected.</small>
        <div class="row w-full no-select align-center g-10 space-between">
            <div onclick="this.closest('.modal').classList.remove('active')" style="border:1px solid var(--rgt-01);background:var(--rgt-005)" class="h-40 row align-center justify-center br-5 w-fit p-10 p-x-20">Cancel</div>
            <div onclick="window.location.href=this.dataset.url" style="background:var(--primary);color:var(--primary-text)" class="h-40 proceed-btn row align-center justify-center br-5 w-fit p-10 p-x-20">Yes! Proceed</div>
        </div>
    </div>
</section>
   
@endsection
@section('js')
    <script class="js">
        function DeletePrompt(link){
            document.querySelector('.delete.modal').querySelector('.proceed-btn').dataset.url=link;
            document.querySelector('.delete.modal').classList.add('active');
        }
    </script>
@endsection