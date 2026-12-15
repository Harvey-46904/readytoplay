@extends('voyager::master')

@section('page_title', 'Jornadas de sorteos')

@section('content')
<div class="page-content container-fluid">

    <h1 class="page-title">
        <i class="voyager-ticket"></i>
        Sorteos del torneo: {{ $torneo->nombre }}
    </h1>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
        <ul style="margin-bottom: 0;">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="panel panel-bordered">
        <div class="panel-heading">
            <h3 class="panel-title">
                <i class="voyager-plus"></i>
                Crear jornada de sorteo
            </h3>
        </div>

        <div class="panel-body">

            <p class="text-muted">
                Selecciona los partidos que formarán parte del sorteo.
                Puedes escoger solamente algunos encuentros de una fecha.
            </p>

            @if($partidos->isEmpty())

            <div class="alert alert-info">
                No hay partidos programados disponibles para crear una jornada.
            </div>

            @else

            <form method="POST" action="{{ route('admin.torneos.jornadas.store', $torneo->id) }}">

                @csrf

                <div class="form-group">
                    <label><strong>Tipo de jornada</strong></label>

                    <div class="radio">
                        <label>
                            <input type="radio" name="tipo" value="publica" checked>
                            <strong>Pública</strong>
                            <span class="text-muted">
                                — Todos pueden participar gratis.
                            </span>
                        </label>
                    </div>

                    <div class="radio">
                        <label>
                            <input type="radio" name="tipo" value="exclusiva">
                            <strong>Exclusiva</strong>
                            <span class="text-muted">
                                — Cuesta 1 punto participar.
                            </span>
                        </label>
                    </div>
                </div>


                <div class="row">

                    <div class="col-md-6">
                        <label>Nombre del sorteo</label>

                        <input type="text" name="nombre" class="form-control" placeholder="Ej: Clásicos"
                            value="{{ old('nombre') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label>Premio</label>

                        <input type="text" name="premio" class="form-control" placeholder="Ej: Sixpack de cerveza"
                            value="{{ old('premio') }}" required>
                    </div>

                </div>

                <hr>

                @foreach($partidos as $fecha => $partidosDelDia)

                <div class="panel panel-default">

                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <i class="voyager-calendar"></i>
                            {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}

                            <span class="label label-info">
                                {{ $partidosDelDia->count() }} partidos disponibles
                            </span>
                        </h4>
                    </div>

                    <div class="panel-body">

                        @foreach($partidosDelDia as $partido)

                        <div class="row" style="padding: 12px 0; border-bottom: 1px solid #eee;">

                            <div class="col-md-1">
                                <input type="checkbox" name="partidos[]" value="{{ $partido->id }}" {{
                                    in_array($partido->id, old('partidos', [])) ? 'checked' : '' }}>
                            </div>

                            <div class="col-md-5">
                                <strong>
                                    {{ $partido->equipoLocal->nombre }}
                                    vs
                                    {{ $partido->equipoVisitante->nombre }}
                                </strong>

                                <br>

                                <small class="text-muted">
                                    {{ $partido->fecha_hora->format('h:i A') }}
                                </small>
                            </div>

                            <div class="col-md-5">

                                <label>Tipo de pronóstico</label>

                                <select name="tipos[{{ $partido->id }}]" class="form-control">

                                    <option value="ganador" {{ old('tipos.'.$partido->id) == 'ganador' ? 'selected' : ''
                                        }}>
                                        Ganador / Empate
                                    </option>

                                    <option value="goles_paridad" {{ old('tipos.'.$partido->id) == 'goles_paridad' ?
                                        'selected' : '' }}>
                                        Total de goles: Par / Impar
                                    </option>

                                </select>

                            </div>

                        </div>

                        @endforeach

                    </div>
                </div>

                @endforeach

                <button type="submit" class="btn btn-primary">
                    <i class="voyager-check"></i>
                    Crear jornada
                </button>

            </form>

            @endif

        </div>
    </div>


    {{-- Jornadas existentes --}}

    <div class="panel panel-bordered">

        <div class="panel-heading">
            <h3 class="panel-title">
                <i class="voyager-list"></i>
                Jornadas creadas
            </h3>
        </div>

        <div class="panel-body">

            @forelse($jornadas as $jornada)

            <div class="panel panel-default">

                <div class="panel-heading">

                    <strong style="font-size: 18px;">
                        {{ $jornada->nombre ?? 'Jornada del '.$jornada->fecha->format('d/m/Y') }}
                    </strong>

                    <br>

                    <small class="text-muted">
                        <i class="voyager-gift"></i>
                        Premio: {{ $jornada->premio ?? 'Sin premio registrado' }}
                    </small>

                    <br>

                    <small class="text-muted">
                        Fecha: {{ $jornada->fecha->format('d/m/Y') }}
                    </small>

                    @if($jornada->estado == 'pendiente')
                    <span class="label label-warning">Pendiente</span>
                    @elseif($jornada->estado == 'activa')
                    <span class="label label-success">Activa</span>
                    @else
                    <span class="label label-default">Cerrada</span>
                    @endif
                <small class="text-danger">
                        evento {{ $jornada->tipo == 'publica' ? 'público' : 'exclusivo' }}
                    </small>
                </div>

                <div class="panel-body">
                    <div class="clearfix" style="margin-top: 20px;">


                        @if($jornada->estado == 'pendiente')

                        <form method="POST" action="{{ route('admin.jornadas.activar', $jornada->id) }}"
                            onsubmit="return confirm('¿Deseas activar esta jornada para los usuarios?');">

                            @csrf

                            <button type="submit" class="btn btn-success">
                                <i class="voyager-play"></i>
                                Activar jornada
                            </button>

                        </form>

                        @elseif($jornada->estado == 'activa')

                        <form method="POST" action="{{ route('admin.jornadas.cerrar', $jornada->id) }}"
                            onsubmit="return confirm('¿Deseas cerrar esta jornada?');">

                            @csrf

                            <button type="submit" class="btn btn-danger">
                                <i class="voyager-lock"></i>
                                Cerrar jornada
                            </button>

                        </form>

                        @elseif($jornada->estado == 'cerrada')

                        <a href="{{ route('admin.jornadas.ruleta', $jornada->id) }}" class="btn btn-primary">

                            <i class="voyager-ticket"></i>

                            @if($jornada->ganador_participacion_id)
                            Ver ganador
                            @else
                            Ver ruleta
                            @endif

                        </a>

                        @endif

                    </div>
                    @foreach($jornada->jornadaPartidos as $item)

                    <p>
                        <strong>
                            {{ $item->partido->equipoLocal->nombre }}
                            vs
                            {{ $item->partido->equipoVisitante->nombre }}
                        </strong>

                        <span class="label label-info">
                            {{ $item->tipo_pronostico == 'ganador'
                            ? 'Ganador / Empate'
                            : 'Goles Par / Impar' }}
                        </span>
                    </p>

                    @endforeach

                </div>

            </div>

            @empty

            <p class="text-muted">
                Todavía no has creado jornadas para este torneo.
            </p>

            @endforelse

        </div>
    </div>

</div>
@endsection