@extends('layout.users.app')
@section('title')
    Transactions
@endsection
@section('main')
    <section class="w-full column g-10px">
        <strong class="font-weight-800 font-size-1rem">Transaction History</strong>
        @if ($trx->isEmpty())
          @include('components.utilities',[
            'empty' => true,
            'text' => 'No transaction found'
          ])  
        @else
          <div style="grid-template-columns: repeat(auto-fit,minmax(min(300px,100%),1fr))" class="grid w-full g-10px place-center">
              @foreach ($trx as $data)
                <div class="w-full br-20px bg-light border-width-1px border-style-solid border-color-rgt-01 column p-15px">
                    <div class="row align-center space-between g-10px w-full">
                        @if ($data->class == 'credit')
                            <div style="background:rgb(76, 175, 80,0.1);color:#4caf50;" class="no-shrink h-30px w-30px box-shadow circle column align-center justify-center">
                              <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M9 13.589L17.6066 4.98242L19.0208 6.39664L10.4142 15.0032H18V17.0032H7V6.00324H9V13.589Z"></path></svg>
                            </div>
                        @else
                            <div style="background:rgb(255, 0, 0,0.1);color:red;" class="no-shrink h-30px box-shadow w-30px circle column align-center justify-center">
                              <svg viewBox="0 0 24 24" fill="CurrentColor" xmlns="http://www.w3.org/2000/svg" height="20" width="20"><path d="M16.0037 9.41421L7.39712 18.0208L5.98291 16.6066L14.5895 8H7.00373V6H18.0037V17H16.0037V9.41421Z"></path></svg>
                            </div>
                        @endif
                        {{-- new --}}
                        <div class="column m-right-auto g-5px">
                            <strong class="font-weight-900 {{ $data->class == 'credit' ? 'c-green' : '' }}">{{ $data->class == 'credit' ? '+' : '-' }}&#8358;{{ number_format($data->amount,2) }}</strong>
                        <span class="opacity-07">{{ $data->title }}</span>
                        <small class="opacity-07 font-weight-700">Transaction fee : &#8358;{{ number_format($data->fee,2) }}</small>
                        <small class="c-dim font-weight-700">{{ $data->date->format('jS M Y, h:i A') }}</small>
                        </div>
                        <div class="status {{ $data->status == 'success' ? 'green' : ($data->status == 'pending' ? 'gold' : ($data->status == 'rejected' ? 'red' : 'primary')) }}">{{ $data->status }}</div>
                    </div>
                  
                </div>
            @endforeach
          </div>
            @if ($trx->lastPage() > 1)
                @include('components.utilities',[
                    'data' => $trx,
                    'paginate' => true
                ])
            @endif
        @endif
    </section>
@endsection