@extends('voyager::master')

@section('page_title', 'Eventos del partido')

@section('content')

<div class="page-content container-fluid">

    <h1 class="page-title">
        <i class="voyager-list"></i>
        Eventos del partido
    </h1>

    <div class="panel panel-bordered">
        <div class="panel-body">

            <h3>{{ $partido->torneo->nombre }}</h3>

            <h2>
                {{ $partido->equipoLocal->nombre }}
                VS
                {{ $partido->equipoVisitante->nombre }}
            </h2>

            <h4>
                {{ $partido->fecha_hora->format('d/m/Y h:i A') }}
            </h4>
<livewire:panel-partido :partido="$partido->id" />
        </div>
    </div>

</div>

@stop