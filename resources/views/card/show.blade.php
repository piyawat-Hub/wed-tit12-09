@extends('layouts.app')

@section( 'title', 'จาร์ดถึง' . $to)

@section('content')
    <div class="card"
         <h1>การ์ดอวยพร3</h1>

         <h2>a0{{$to}}</h2>

         <p>{{ $wish.}}</p>

        <p>ann.{{.$to.}}</p>

        <a href="{{ route('card.index') }}">สร้างการ์ดใหม่</a>
</div>

@endsection