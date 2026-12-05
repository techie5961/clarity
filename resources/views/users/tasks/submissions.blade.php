@extends('layout.users.app')
@section('title')
    Task Submissions
@endsection
@section('main')
    <section class="w-full column g-10px">
        <strong class="font-size-1rem font-weight-900">Task Submissions</strong>
        @if ($proofs->isEmpty())
            @include('components.utilities',[
                'empty' => true,
                'data' => 'No submission yet'
            ])
        @else
           <div style="grid-template-columns: repeat(auto-fit,minmax(min(100%,300px),1fr))" class="w-full grid place-center g-10px">
             @foreach ($proofs as $data)
                <div class="w-full p-15px br-10px column g-10px bg-light border-width-1px border-style-solid border-color-rgt-01">
                    <div class="row overflow-hidden w-full align-center space-between g-10px">
                        <div class="row align-center g-5px">
                            <img src="{{ asset('tasks/categories/'.json_decode(json_decode($data->task)->category)->icon.'') }}" alt="" class="w-30px">
                        <strong>{{ json_decode($data->task)->title }}</strong>

                        </div>
                        <div class="status {{ $data->status == 'pending' ? 'gold' : ($data->status == 'rejected' ? 'red' : ($data->status == 'approved' ? 'green' : 'primary')) }}">{{ $data->status }}</div>
                    </div>
                    <div class="hr" vitecss-type="solid"></div>
                  {{-- new row --}}
                    <div class="row">
                        <span>Submitted : {{ $data->date->format('d M Y, h:i A') }}</span>
                    </div>
                     {{-- new row --}}
                    <div class="row">
                        <span>Reward : &#8358;{{ number_format(json_decode($data->task)->earning,2) }}</span>
                    </div>
                    
                    @foreach (json_decode($data->proofs) as $key => $proof)
                         {{-- new row --}}
                    <div class="row">
                        <span>{!! $key !!} : {!! $proof !!}</span>
                    </div>
                    @endforeach
                </div>
            @endforeach
           </div>
            @if ($proofs->lastPage() > 1)
                @include('components.utilities',[
                    'paginate' => true,
                    'data' => $proofs
                ])
            @endif
        @endif
    </section>
@endsection