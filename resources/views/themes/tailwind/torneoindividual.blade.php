@extends('theme::layouts.app')

@section('content')

<div class="py-20">
    <div class="sm:mx-auto sm:w-full sm:max-w-5xl text-center">

        <h1 class="max-w-md text-4xl font-extrabold green sm:mx-auto lg:max-w-none lg:text-5xl sm:text-center">
            {{$torneo->nombre}}</h1>
        <p class="max-w-md mx-auto mt-5 text-lg text-light lg:max-w-none lg:text-xl sm:text-center">categoria:
            {{$torneo->categoria}} </p>
        <p class="max-w-md mx-auto mt-5 text-lg text-light lg:max-w-none lg:text-xl sm:text-center">inicio:
            {{$torneo->fecha_inicio}} </p>
    </div>


</div>
<div class="container">
    <div class="row">
        <div class="col-md-6">
            <img src="{{ asset('storage/' . $torneo->banner) }}" class="card-img-top" style=""
                alt="{{ $torneo->nombre }}">
        </div>
        <div class="col-md-6 text-center">


            {!! $torneo->informacion !!}
        </div>
    </div>
</div>
<div class="py-20">
    <div class="sm:mx-auto sm:w-full sm:max-w-5xl">

        <h1
            class=" text-center max-w-md text-4xl font-extrabold green sm:mx-auto lg:max-w-none lg:text-5xl sm:text-center">
            Equipos Participantes</h1>

    </div>


</div>
<div class="marquee ">

    <div class="marquee-track">

        @foreach($equipos as $equipo)
        <a href="{{ route('equipo.jugadores', $equipo->id) }}">
            <div class="equipo-item">
                <img src="{{ Voyager::image($equipo->logo) }}">

                <h4 class="green">
                    {{$equipo->nombre}}
                </h4>
            </div>
        </a>
        @endforeach
    </div>
</div>

<div class="row justify-content-center mt-5">
    <div class="col-md-10">

        <h3 class="mb-4">
            <i class="voyager-calendar"></i>
            Programación de partidos
        </h3>

        @forelse($partidos as $fecha => $encuentros)

        <div class="panel panel-bordered  mb-4">

            <!-- FECHA -->
            <div class="panel-heading">
                <h4 class="panel-title green">
                    <i class="voyager-calendar"></i>

                    {{ \Carbon\Carbon::parse($fecha)->locale('es')->translatedFormat('l d/m/Y') }}

                    <span class="badge badge-primary">
                        {{ $encuentros->count() }} partidos
                    </span>
                </h4>
            </div>

            <div class="panel-body ">

                @foreach($encuentros as $partido)

                @php
                $localGana = $partido->goles_local > $partido->goles_visitante;
                $visitanteGana = $partido->goles_visitante > $partido->goles_local;
                $finalizado = $partido->estado == 'finalizado';
                $enjuego = $partido->estado == 'en_juego';
                @endphp
                @if($enjuego)
                <a href="{{ route('marcador.publico', $partido->id) }}" target="_blank"
                    class="partido-card mb-3 bg-dark d-block" style="text-decoration: none;">
                    @else
                    <div class="partido-card mb-3 bg-dark">
                        @endif


                        <div class="row align-items-center">

                            <!-- HORA -->
                            <div class="col-md-2 text-center">
                                <div class="partido-hora ">
                                    <i class="voyager-clock"></i>
                                    <h4 class="text-light">{{ $partido->fecha_hora->format('g:i A') }}</h4>

                                </div>

                                @if($finalizado)
                                <span class="label label-default green">
                                    Finalizado
                                </span>
                                @else
                                <span class="label label-success green">
                                    {{ ucfirst(str_replace('_', ' ', $partido->estado)) }}
                                </span>
                                @if($enjuego)
    <span class="live-badge">
        <span class="live-dot"></span>
        LIVE
    </span>
@endif
                                @endif
                            </div>

                            <!-- EQUIPO LOCAL -->
                            <div class="col-md-4 text-center">
                                <h4
                                    class="partido-equipo {{ $finalizado && $localGana ? 'equipo-ganador' : '' }} {{ $finalizado && $visitanteGana ? 'equipo-perdedor' : '' }}">
                                    {{ $partido->equipoLocal->nombre ?? 'Equipo eliminado' }}
                                </h4>
                            </div>

                            <!-- MARCADOR -->
                            <div class="col-md-2 text-center">

                                @if($finalizado || $enjuego)

                                <div class="partido-marcador">
                                    <span class="{{ $localGana ? 'marcador-ganador' : '' }}">
                                        {{ $partido->goles_local }}
                                    </span>

                                    <span class="marcador-separador">:</span>

                                    <span class="{{ $visitanteGana ? 'marcador-ganador' : '' }}">
                                        {{ $partido->goles_visitante }}
                                    </span>
                                </div>

                                @else

                                <div class="partido-vs">
                                    VS
                                </div>

                                @endif

                            </div>

                            <!-- EQUIPO VISITANTE -->
                            <div class="col-md-4 text-center">
                                <h4
                                    class="partido-equipo {{ $finalizado && $visitanteGana ? 'equipo-ganador' : '' }} {{ $finalizado && $localGana ? 'equipo-perdedor' : '' }}">
                                    {{ $partido->equipoVisitante->nombre ?? 'Equipo eliminado' }}
                                </h4>
                            </div>

                        </div>

                        @if($enjuego)
                </a>
                @else
            </div>
            @endif

            @endforeach

        </div>
    </div>

    @empty

    <div class="alert alert-info">
        Todavía no hay partidos programados para este torneo.
    </div>

    @endforelse
  
</div>
</div>



@endsection