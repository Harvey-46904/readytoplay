@extends('theme::layouts.app')

@section('content')


<div class="container">
    <div class="row">
         <div class="text-center mb-4">
               <span class="live-badge">
        <span class="live-dot"></span>
        LIVE
    </span>
           
        </div>
        
        <livewire:marcador-partido :partido="$partido" />
    </div>

<div class="row">

    {{-- JUGADORES EQUIPO LOCAL --}}
    <div class="col-md-6">

        <h3>{{ $equipo->equipoLocal->nombre }}</h3>
        <div class="row">

        
        @foreach($equipo->equipoLocal->jugadores as $jugador)
            <div class="col-md-2 col-3">
            <img src="{{ Voyager::image($jugador->avatar) }}" class="card-img-top " style="" alt="{{ $jugador->name }}">
                    {{ $jugador->name }}
            </div>
        @endforeach
        </div>

    </div>


    {{-- JUGADORES EQUIPO VISITANTE --}}
    <div class="col-md-6">

        <h3>{{ $equipo->equipoVisitante->nombre }}</h3>
        <div class="row">

        
        @foreach($equipo->equipoVisitante->jugadores as $jugador)

               <div class="col-md-2 col-3">
            <img src="{{ Voyager::image($jugador->avatar) }}" class="card-img-top " style="" alt="{{ $jugador->name }}">
                    {{ $jugador->name }}
            </div>
        @endforeach
</div>
    </div>

</div>

</div>




@endsection