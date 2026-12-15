@extends('voyager::master')

@section('page_title', 'Ruleta de ganadores')

@section('content')
<style>
.ruleta-contenedor {
    padding: 35px 15px;
    background: #17152f;
    color: white;
    border-radius: 15px;
    margin-top: 20px;
}

.ruleta-contenedor h2 {
    color: white;
    font-weight: bold;
}

.ruleta-circulo {
    width: 280px;
    height: 280px;
    border-radius: 50%;
    margin: 35px auto;
    border: 12px solid #f5c542;
    background: radial-gradient(circle, #494078, #211b48);
    box-shadow: 0 0 25px rgba(245,197,66,.5);
    display: flex;
    justify-content: center;
    align-items: center;
    position: relative;
}

#nombre-ruleta {
    font-size: 25px;
    font-weight: bold;
    color: white;
    padding: 15px;
    word-break: break-word;
}

.ruleta-puntero {
    position: absolute;
    top: -30px;
    color: #f5c542;
    font-size: 40px;
    z-index: 2;
}

#mensaje-ruleta {
    color: #f5c542;
    font-weight: bold;
}

.participantes-ruleta {
    margin-top: 25px;
}

.participante-item {
    display: inline-block;
    background: #39335f;
    border: 1px solid #7166a8;
    border-radius: 20px;
    padding: 9px 15px;
    margin: 5px;
    color: white;
}

.ganador-final {
    padding: 40px 20px;
    background: #e8f8ee;
    border-radius: 12px;
    margin-top: 20px;
}

.ganador-final h1 {
    color: #219653;
    font-size: 38px;
    font-weight: bold;
}

.icon-trofeo {
    font-size: 80px;
    color: #e5a900;
}
</style>
<div class="page-content container-fluid">

    <h1 class="page-title">
        <i class="voyager-ticket"></i>
        Ruleta de ganadores
    </h1>

    <div class="panel panel-bordered">

        <div class="panel-heading">
            <h3 class="panel-title">
                Torneo: {{ $jornada->torneo->nombre }}
                |
                Jornada: {{ $jornada->fecha->format('d/m/Y') }}
            </h3>
        </div>

        <div class="panel-body">

            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <h3>Participantes elegibles</h3>

            <p class="text-muted">
                Solamente participan quienes acertaron todos los pronósticos.
            </p>
@if($elegibles->isNotEmpty())

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Participante</th>
                    <th>Correo electrónico</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
                @foreach($elegibles as $participante)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>
                                {{ $participante->usuario->name ?? 'Participante' }}
                            </strong>
                        </td>

                        <td>
                            {{ $participante->usuario->email ?? 'Sin correo' }}
                        </td>

                        <td>
                            @if($jornada->ganador_participacion_id == $participante->id)
                                <span class="label label-success">
                                    <i class="voyager-trophy"></i> Ganador
                                </span>
                            @else
                                <span class="label label-info">
                                    Elegible
                                </span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@else

    <div class="alert alert-warning">
        No hay participantes elegibles.
    </div>

@endif

           
@if($ganador)

    <div class="text-center">

        @if(session('animar_ruleta'))

            <div class="ruleta-contenedor">

                <h2>¡ES HORA DEL SORTEO!</h2>

                <p>Estos son los participantes que acertaron todo.</p>

                <div class="ruleta-circulo">
                    <div class="ruleta-puntero">▼</div>

                    <div id="nombre-ruleta">
                        ¡Preparados!
                    </div>
                </div>

                <h3 id="mensaje-ruleta">
                    <i class="voyager-refresh"></i>
                    Girando la ruleta...
                </h3>

                <div class="participantes-ruleta">

                    @foreach($elegibles as $participante)

                        <span class="participante-item">
                            {{ $participante->usuario->name ?? 'Participante' }}
                        </span>

                    @endforeach

                </div>

            </div>

        @else

            <div class="ganador-final">

                <i class="voyager-trophy icon-trofeo"></i>

                <h2>¡TENEMOS GANADOR!</h2>

                <h1>
                    {{ $ganador->usuario->name ?? 'Participante ganador' }}
                </h1>

                <span class="label label-success">
                    GANADOR DEL SORTEO
                </span>

                <p style="margin-top: 20px;">
                    Sorteo realizado:
                    {{ $jornada->sorteada_at->format('d/m/Y h:i A') }}
                </p>

            </div>

        @endif

    </div>

@elseif($elegibles->isEmpty())

    <div class="alert alert-warning">
        No hay participantes que hayan acertado todos los pronósticos.
    </div>

@else

    <div class="alert alert-info">
        Hay {{ $elegibles->count() }} participantes elegibles.
        Puedes realizar el sorteo.
    </div>

    <form method="POST"
          action="{{ route('admin.jornadas.girar', $jornada->id) }}"
          onsubmit="return confirm('¿Deseas realizar el sorteo?');">

        @csrf

        <button type="submit" class="btn btn-primary btn-lg">
            <i class="voyager-play"></i>
            GIRAR RULETA
        </button>

    </form>

@endif


            <hr>

            <a href="{{ route('admin.torneos.jornadas.index', $jornada->torneo_id) }}" class="btn btn-default">

                <i class="voyager-arrow-left"></i>
                Volver a jornadas

            </a>

        </div>
    </div>

</div>

@if(session('animar_ruleta'))
<script>
document.addEventListener('DOMContentLoaded', function () {

    const participantes = @json(
        $elegibles->map(function ($participante) {
            return $participante->usuario->name ?? 'Participante';
        })->values()
    );

    const ganador = @json(
        $ganador->usuario->name ?? 'Participante ganador'
    );

    const pantalla = document.getElementById('nombre-ruleta');
    const mensaje = document.getElementById('mensaje-ruleta');

    if (!participantes.length || !pantalla) {
        return;
    }

    let vueltas = 0;
    let intervalo = 65;
    const duracion = 5000;

    const inicio = Date.now();

    function girar() {

        const aleatorio = Math.floor(
            Math.random() * participantes.length
        );

        pantalla.textContent = participantes[aleatorio];

        const transcurrido = Date.now() - inicio;

        if (transcurrido < duracion) {

            vueltas++;

            if (transcurrido > 3500) {
                intervalo += 35;
            }

            setTimeout(girar, intervalo);

        } else {

            // Revelamos el ganador que Laravel guardó.
            pantalla.textContent = ganador;

            mensaje.innerHTML =
                '<i class="voyager-trophy"></i> ¡TENEMOS GANADOR!';

            pantalla.style.color = '#f5c542';
            pantalla.style.transform = 'scale(1.2)';
            pantalla.style.transition = 'transform .5s';

            setTimeout(function () {
                window.location.reload();
            }, 3500);
        }
    }

    girar();

});
</script>
@endif

@stop