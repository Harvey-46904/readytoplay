
@extends('theme::layouts.app')

@section('content')

<style>
.rtp-pronosticos {
    max-width: 1050px;
    margin: auto;
    padding: 25px 15px 60px;
    color: #fff;
}

.rtp-header {
    background:
        radial-gradient(circle at 90% 10%, rgba(0,229,139,.20), transparent 35%),
        linear-gradient(130deg, #101e32, #080f1c);
    border: 1px solid rgba(0,229,139,.4);
    border-radius: 20px;
    padding: 28px;
    margin-bottom: 30px;
}

.rtp-header h2 {
    font-size: 28px;
    font-weight: 900;
    margin: 10px 0;
}

.rtp-green {
    color: #00e58b;
}

.rtp-muted {
    color: #aab6c8;
}

.rtp-premio {
    display: inline-block;
    padding: 10px 16px;
    margin-top: 10px;
    border-radius: 10px;
    background: rgba(255,193,7,.10);
    border: 1px solid rgba(255,193,7,.25);
    color: #ffc857;
    font-weight: 700;
}

/* PARTIDO */

.rtp-partido {
    background: linear-gradient(135deg, #101d32, #080f1c);
    border: 1px solid #263e5e;
    border-radius: 18px;
    padding: 23px;
    margin-bottom: 22px;
}

.rtp-partido:hover {
    border-color: rgba(0,229,139,.6);
}

.rtp-fecha {
    font-size: 13px;
    color: #aab6c8;
}

.rtp-equipos {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 20px;
    margin: 20px 0 25px;
    text-align: center;
}

.rtp-equipo {
    flex: 1;
    font-size: 18px;
    font-weight: 800;
    color: #fff;
}

.rtp-vs {
    font-weight: 900;
    color: #ffc857;
    font-size: 18px;
}

/* OPCIONES */

.rtp-pregunta {
    color: #00e58b;
    font-weight: 800;
    text-align: center;
    margin-bottom: 15px;
}

.rtp-opciones {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.rtp-opcion {
    flex: 1;
    min-width: 120px;
    cursor: pointer;
    margin: 0;
}

.rtp-opcion input {
    display: none;
}

.rtp-opcion-contenido {
    display: flex;
    min-height: 65px;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #344963;
    background: #18263b;
    color: #dce5f1;
    font-size: 14px;
    font-weight: 700;
    transition: .2s;
}

.rtp-opcion:hover .rtp-opcion-contenido {
    border-color: #00e58b;
    color: #00e58b;
}

.rtp-opcion input:checked + .rtp-opcion-contenido {
    background: rgba(0,229,139,.15);
    border: 2px solid #00e58b;
    color: #00e58b;
    box-shadow: 0 0 15px rgba(0,229,139,.12);
}

.rtp-opcion input:focus-visible + .rtp-opcion-contenido {
    outline: 2px solid #fff;
    outline-offset: 3px;
}

/* REGISTRO */

.rtp-submit {
    display: block;
    width: 100%;
    max-width: 450px;
    margin: 30px auto 0;
    padding: 17px;
    border: none;
    border-radius: 13px;
    color: #06170f;
    background: linear-gradient(90deg, #00d77d, #00f29a);
    font-size: 16px;
    font-weight: 900;
    box-shadow: 0 5px 20px rgba(0,229,139,.2);
    transition: .2s;
}

.rtp-submit:hover {
    filter: brightness(1.1);
    transform: translateY(-2px);
}

/* CONFIRMACION */

.rtp-confirmacion {
    text-align: center;
    padding: 45px 20px;
    border-radius: 20px;
    background: linear-gradient(135deg, #102b28, #101d32);
    border: 1px solid rgba(0,229,139,.5);
}

.rtp-confirmacion-icon {
    font-size: 65px;
    margin-bottom: 15px;
}

.rtp-volver {
    display: inline-block;
    padding: 13px 25px;
    border-radius: 10px;
    background: #00df88;
    color: #06170f !important;
    text-decoration: none !important;
    font-weight: 800;
    margin-top: 20px;
}

@media(max-width:576px) {
    .rtp-pronosticos {
        padding: 15px 12px 40px;
    }

    .rtp-header {
        padding: 22px 18px;
    }

    .rtp-header h2 {
        font-size: 23px;
    }

    .rtp-partido {
        padding: 17px 13px;
    }

    .rtp-equipos {
        gap: 8px;
    }

    .rtp-equipo {
        font-size: 15px;
    }

    .rtp-opcion {
        min-width: calc(50% - 10px);
    }

    .rtp-opcion-contenido {
        font-size: 12px;
        min-height: 60px;
    }
}
</style>

<div class="rtp-pronosticos">

    {{-- ENCABEZADO --}}
    <div class="rtp-header">

        <span class="rtp-green font-weight-bold">
            READY TO PLAY / PRONÓSTICOS
        </span>

        <h2>{{ $jornada->nombre }}</h2>

        <p class="rtp-muted mb-2">
            {{ $jornada->torneo->nombre }}
        </p>

        <div class="rtp-muted">
            📅 {{ $jornada->fecha->format('d/m/Y') }}
            &nbsp; | &nbsp;
            ⚽ {{ $jornada->jornadaPartidos->count() }}
            {{ $jornada->jornadaPartidos->count() == 1 ? 'partido' : 'partidos' }}
        </div>

        @if($jornada->premio)
            <div class="rtp-premio">
                🏆 Premio: {{ $jornada->premio }}
            </div>
        @endif

        @if($jornada->tipo === 'exclusiva')
            <div class="mt-3">
                <span class="rtp-green font-weight-bold">
                    ⭐ Participación: 1 punto
                </span>
            </div>
        @else
            <div class="mt-3">
                <span class="rtp-green font-weight-bold">
                    ✓ Participación gratuita
                </span>
            </div>
        @endif

    </div>

    {{-- MENSAJES --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- SI YA PARTICIPÓ --}}
    @if($participacion)

        <div class="rtp-confirmacion">

            <div class="rtp-confirmacion-icon">🏆</div>

            <h2 class="rtp-green font-weight-bold">
                ¡YA ESTÁS PARTICIPANDO!
            </h2>

            <p class="rtp-muted">
                Tus pronósticos fueron registrados correctamente.
                No puedes modificarlos.
            </p>

            <a href="{{ route('wave.dashboard') }}" class="rtp-volver">
                ← VOLVER AL INICIO
            </a>

        </div>

    @else

        {{-- FORMULARIO --}}
        <form method="POST"
              action="{{ route('pronosticos.store', $jornada->id) }}">

            @csrf

            <div class="mb-4">
                <h3 class="font-weight-bold">
                    ⚽ Pronostica los partidos
                </h3>

                <p class="rtp-muted">
                    Selecciona una respuesta para cada encuentro.
                </p>
            </div>

            @foreach($jornada->jornadaPartidos as $item)

                @php
                    $partido = $item->partido;
                @endphp

                <div class="rtp-partido">

                    <div class="text-center">
                        <span class="rtp-fecha">
                            🕒 {{ $partido->fecha_hora->format('d/m/Y h:i A') }}
                        </span>
                    </div>

                    <div class="rtp-equipos">

                        <div class="rtp-equipo">
                            {{ $partido->equipoLocal->nombre }}
                        </div>

                        <div class="rtp-vs">VS</div>

                        <div class="rtp-equipo">
                            {{ $partido->equipoVisitante->nombre }}
                        </div>

                    </div>

                    {{-- PRONOSTICO GANADOR --}}
                    @if($item->tipo_pronostico == 'ganador')

                        <p class="rtp-pregunta">
                            ¿Quién ganará el partido?
                        </p>

                        <div class="rtp-opciones">

                            <label class="rtp-opcion">
                                <input type="radio"
                                       name="respuestas[{{ $partido->id }}]"
                                       value="local"
                                       required>

                                <span class="rtp-opcion-contenido">
                                    {{ $partido->equipoLocal->nombre }}
                                </span>
                            </label>

                            <label class="rtp-opcion">
                                <input type="radio"
                                       name="respuestas[{{ $partido->id }}]"
                                       value="empate">

                                <span class="rtp-opcion-contenido">
                                    Empate
                                </span>
                            </label>

                            <label class="rtp-opcion">
                                <input type="radio"
                                       name="respuestas[{{ $partido->id }}]"
                                       value="visitante">

                                <span class="rtp-opcion-contenido">
                                    {{ $partido->equipoVisitante->nombre }}
                                </span>
                            </label>

                        </div>

                    {{-- PRONOSTICO GOLES PARIDAD --}}
                    @elseif($item->tipo_pronostico == 'goles_paridad')

                        <p class="rtp-pregunta">
                            ¿El total de goles será par o impar?
                        </p>

                        <div class="rtp-opciones">

                            <label class="rtp-opcion">
                                <input type="radio"
                                       name="respuestas[{{ $partido->id }}]"
                                       value="par"
                                       required>

                                <span class="rtp-opcion-contenido">
                                    🔢 PAR
                                </span>
                            </label>

                            <label class="rtp-opcion">
                                <input type="radio"
                                       name="respuestas[{{ $partido->id }}]"
                                       value="impar">

                                <span class="rtp-opcion-contenido">
                                    🔢 IMPAR
                                </span>
                            </label>

                        </div>

                    @endif

                </div>

            @endforeach

            <div class="text-center">

                <button type="submit" class="rtp-submit">
                    ✓ REGISTRAR MIS PRONÓSTICOS
                </button>

                <p class="rtp-muted mt-3">
                    Verifica tus selecciones antes de confirmar.
                    Una vez registrados, no podrás modificarlos.
                </p>

            </div>

        </form>

    @endif

</div>

@endsection
