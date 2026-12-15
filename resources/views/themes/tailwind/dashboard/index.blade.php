
@extends('theme::layouts.app')

@section('content')

<style>
/* =========================
   READYTOPLAY - DASHBOARD
========================= */

.rtp-dashboard {
    max-width: 1150px;
    margin: auto;
    padding: 25px 15px 60px;
    color: #fff;
}

.rtp-dashboard * {
    box-sizing: border-box;
}

.rtp-green {
    color: #00e58b;
}

.rtp-muted {
    color: #aab6c8;
}

/* HERO PUNTOS */

.rtp-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 35px;
    min-height: 190px;
    border-radius: 22px;
    margin-bottom: 35px;
    background:
        radial-gradient(circle at 85% 20%, rgba(0,229,139,.25), transparent 35%),
        linear-gradient(120deg, #101c30, #07101d 70%);
    border: 1px solid rgba(0,229,139,.5);
    box-shadow: 0 10px 35px rgba(0,0,0,.3);
}

.rtp-hero h2 {
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 8px;
}

.rtp-puntos {
    font-size: 58px;
    line-height: 1;
    font-weight: 900;
    color: #00e58b;
}

.rtp-puntos small {
    font-size: 17px;
    color: #fff;
}

.rtp-hero-icon {
    font-size: 100px;
    opacity: .85;
}

/* TITULOS */

.rtp-section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.rtp-section-title h3 {
    font-size: 25px;
    font-weight: 800;
    margin: 0;
}

/* TARJETAS DE JORNADA */

.rtp-jornada {
    position: relative;
    overflow: hidden;
    background:
        radial-gradient(circle at 10% 50%, rgba(0,229,139,.12), transparent 35%),
        linear-gradient(135deg, #101d32, #080f1c);
    border: 1px solid #234467;
    border-radius: 20px;
    padding: 25px;
    margin-bottom: 22px;
    transition: .25s;
}

.rtp-jornada:hover {
    transform: translateY(-3px);
    border-color: #00e58b;
    box-shadow: 0 10px 30px rgba(0,229,139,.10);
}

.rtp-jornada-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
}

.rtp-tag {
    display: inline-block;
    padding: 7px 13px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 800;
    text-transform: uppercase;
}

.rtp-publica {
    color: #00e58b;
    background: rgba(0,229,139,.12);
    border: 1px solid #00a96b;
}

.rtp-exclusiva {
    color: #ffc857;
    background: rgba(255,200,87,.12);
    border: 1px solid #b88a2d;
}

.rtp-fecha {
    color: #c6d1e0;
    font-size: 14px;
}

.rtp-jornada h2 {
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 8px;
}

.rtp-torneo {
    font-size: 17px;
    color: #dce5f1;
    margin-bottom: 15px;
}

.rtp-info {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    color: #b9c6d8;
    font-size: 14px;
    margin: 18px 0;
}

.rtp-premio {
    padding: 15px 18px;
    border-radius: 12px;
    background: rgba(255,193,7,.08);
    border: 1px solid rgba(255,193,7,.2);
    margin-bottom: 18px;
}

.rtp-premio strong {
    color: #ffc857;
    font-size: 18px;
}

/* BOTONES */

.rtp-btn {
    display: block;
    width: 100%;
    text-align: center;
    padding: 15px;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 800;
    text-decoration: none !important;
    transition: .2s;
}

.rtp-btn-primary {
    color: #06170f !important;
    background: linear-gradient(90deg, #00d77d, #00f29a);
    box-shadow: 0 5px 18px rgba(0,229,139,.2);
}

.rtp-btn-primary:hover {
    color: #06170f !important;
    filter: brightness(1.1);
    transform: translateY(-2px);
}

.rtp-btn-disabled {
    color: #aab6c8;
    background: #273246;
    border: 1px solid #3c4b61;
    cursor: not-allowed;
}

/* PRONOSTICOS REGISTRADOS */

.rtp-registrado {
    background: rgba(0,229,139,.07);
    border: 1px solid rgba(0,229,139,.35);
    border-radius: 15px;
    padding: 18px;
    margin-top: 20px;
}

.rtp-registrado h4 {
    color: #00e58b;
    font-weight: 800;
}

.rtp-respuesta {
    background: rgba(0,0,0,.25);
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 10px;
    padding: 13px;
    margin-top: 10px;
}

.rtp-respuesta strong {
    color: #fff;
}

.rtp-estado {
    display: inline-block;
    margin-top: 7px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
}

.rtp-acertado {
    background: rgba(0,229,139,.15);
    color: #00e58b;
}

.rtp-fallado {
    background: rgba(255,75,75,.15);
    color: #ff7777;
}

.rtp-pendiente {
    background: rgba(170,182,200,.15);
    color: #aab6c8;
}

/* COMO FUNCIONA */

.rtp-como {
    margin-top: 40px;
}

.rtp-como-card {
    height: 100%;
    padding: 23px 12px;
    text-align: center;
    border-radius: 15px;
    background: #111e32;
    border: 1px solid #263e5e;
}

.rtp-como-card .rtp-icon {
    font-size: 35px;
    margin-bottom: 12px;
}

.rtp-como-card h5 {
    font-weight: 700;
    font-size: 14px;
    color: #e6edf7;
    margin: 0;
}

/* RESPONSIVE */

@media(max-width: 576px) {
    .rtp-dashboard {
        padding: 15px 12px 40px;
    }

    .rtp-hero {
        padding: 23px 20px;
        min-height: 155px;
    }

    .rtp-hero h2 {
        font-size: 23px;
    }

    .rtp-puntos {
        font-size: 48px;
    }

    .rtp-hero-icon {
        font-size: 65px;
    }

    .rtp-section-title h3 {
        font-size: 21px;
    }

    .rtp-jornada {
        padding: 18px;
    }

    .rtp-jornada h2 {
        font-size: 22px;
    }

    .rtp-torneo {
        font-size: 15px;
    }

    .rtp-info {
        gap: 10px;
        flex-direction: column;
    }
}
</style>

<div class="rtp-dashboard">

    {{-- MENSAJE DE ÉXITO --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
{{-- BANNERS PRINCIPALES --}}
@if(isset($banners) && $banners->count() > 0)

    <section id="inicio" class="rtp-mini-hero">

        <div id="heroCarousel"
             class="carousel slide carousel-fade"
             data-ride="carousel"
             data-interval="5000"
             data-pause="hover">

            @if($banners->count() > 1)
                <ol class="carousel-indicators">
                    @foreach($banners as $key => $banner)
                        <li data-target="#heroCarousel"
                            data-slide-to="{{ $key }}"
                            class="{{ $key == 0 ? 'active' : '' }}">
                        </li>
                    @endforeach
                </ol>
            @endif

            <div class="carousel-inner">

                @foreach($banners as $key => $banner)

                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">

                        <div class="hero-slide"
                             style="background-image: url('{{ Voyager::image($banner->imagen) }}');">

                            <div class="hero-overlay"></div>

                            <div class="container hero-content text-center">

                                @if($banner->texto_principal)
                                    <h1>{{ $banner->texto_principal }}</h1>
                                @endif

                                @if($banner->texto_secundario)
                                    <h2 class="green">
                                        {{ $banner->texto_secundario }}
                                    </h2>
                                @endif

                                @if($banner->parrafo)
                                    <p class="lead">
                                        {{ $banner->parrafo }}
                                    </p>
                                @endif

                                @if($banner->activar_boton && $banner->texto_boton && $banner->url_boton)
                                    <a href="{{ $banner->url_boton }}"
                                       class="btn btn-green">
                                        {{ $banner->texto_boton }}
                                    </a>
                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            @if($banners->count() > 1)

                <a class="carousel-control-prev"
                   href="#heroCarousel"
                   role="button"
                   data-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </a>

                <a class="carousel-control-next"
                   href="#heroCarousel"
                   role="button"
                   data-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </a>

            @endif

        </div>

    </section>

@endif
    {{-- HERO DE PUNTOS --}}
    <div class="rtp-hero">

        <div>
            <span class="rtp-green font-weight-bold">
                READY TO PLAY
            </span>

            <h2>¡Juega, pronostica y gana!</h2>

            <p class="rtp-muted mb-3">
                Tu saldo disponible para participar.
            </p>

            <div class="rtp-puntos">
                {{ auth()->user()->puntos }}
                <small>PTS</small>
            </div>
        </div>

        <div class="rtp-hero-icon">
            🏆
        </div>

    </div>

    {{-- JORNADAS --}}
    <div class="rtp-section-title">
        <h3>📅 Jornadas disponibles</h3>
    </div>

    @forelse($jornadas as $jornada)

        <div class="rtp-jornada">

            <div class="rtp-jornada-top">

                <span class="rtp-tag {{ $jornada->tipo === 'publica' ? 'rtp-publica' : 'rtp-exclusiva' }}">

                    {{ $jornada->tipo === 'publica' ? '● Jornada pública' : '🔒 Jornada exclusiva' }}

                </span>

                <span class="rtp-fecha">
                    📅 {{ $jornada->fecha->format('d/m/Y') }}
                </span>

            </div>

            <h2>{{ $jornada->nombre }}</h2>

            <div class="rtp-torneo">
                <span class="rtp-green font-weight-bold">
                    Campeonato:
                </span>

                {{ $jornada->torneo->nombre }}
            </div>

            <div class="rtp-info">

                <span>
                    ⚽ {{ $jornada->jornada_partidos_count }}
                    {{ $jornada->jornada_partidos_count == 1 ? 'partido disponible' : 'partidos disponibles' }}
                </span>

                @if($jornada->tipo === 'exclusiva')
                    <span>⭐ Participación: 1 punto</span>
                @else
                    <span>🟢 Participación gratuita</span>
                @endif

            </div>

            <div class="rtp-premio">
                🏆 Premio:
                <strong>{{ $jornada->premio ?: 'Por anunciar' }}</strong>
            </div>

            {{-- SI YA PARTICIPÓ --}}
            @if($jornada->participaciones->isNotEmpty())

                @php
                    $participacion = $jornada->participaciones->first();
                @endphp

                <div class="rtp-registrado">

                    <h4>✓ ¡Ya estás participando!</h4>

                    <p class="rtp-muted">
                        Estos son tus pronósticos registrados:
                    </p>

                    @foreach($participacion->respuestas as $respuesta)

                        @php
                            $partido = $respuesta->partido;

                            $textoRespuesta = match($respuesta->respuesta) {
                                'local' => 'Gana '.$partido->equipoLocal->nombre,
                                'visitante' => 'Gana '.$partido->equipoVisitante->nombre,
                                'empate' => 'Empate',
                                'par' => 'Total de goles PAR',
                                'impar' => 'Total de goles IMPAR',
                                default => $respuesta->respuesta
                            };
                        @endphp

                        <div class="rtp-respuesta">

                            <strong>
                                {{ $partido->equipoLocal->nombre }}
                                vs
                                {{ $partido->equipoVisitante->nombre }}
                            </strong>

                            <div class="rtp-muted mt-2">
                                Tu pronóstico:
                                <strong>{{ $textoRespuesta }}</strong>
                            </div>

                            @if($respuesta->acerto === true)
                                <span class="rtp-estado rtp-acertado">
                                    ✓ ACERTADO
                                </span>

                            @elseif($respuesta->acerto === false)
                                <span class="rtp-estado rtp-fallado">
                                    ✕ FALLADO
                                </span>

                            @else
                                <span class="rtp-estado rtp-pendiente">
                                    ● PENDIENTE
                                </span>
                            @endif

                        </div>

                    @endforeach

                </div>

            @else

                {{-- SI TODAVÍA NO PARTICIPÓ --}}
                @if($jornada->tipo === 'publica' || auth()->user()->puntos >= 1)

                    <a href="{{ route('pronosticos.show', $jornada->id) }}"
                       class="rtp-btn rtp-btn-primary">

                        ▶ REALIZAR PRONÓSTICOS

                    </a>

                @else

                    <button class="rtp-btn rtp-btn-disabled" disabled>
                        🔒 Necesitas 1 punto para participar
                    </button>

                @endif

            @endif

        </div>

    @empty

        <div class="rtp-jornada text-center py-5">

            <div style="font-size:55px;">🏟️</div>

            <h3>No hay jornadas activas</h3>

            <p class="rtp-muted mb-0">
                Pronto tendremos nuevos sorteos disponibles.
            </p>

        </div>

    @endforelse

    {{-- COMO FUNCIONA --}}
    <div class="rtp-como">

        <div class="rtp-section-title">
            <h3>⭐ ¿Cómo funciona?</h3>
        </div>

        <div class="row">

            <div class="col-6 col-md-3 mb-3">
                <div class="rtp-como-card">
                    <div class="rtp-icon">⚽</div>
                    <h5>Pronostica los partidos</h5>
                </div>
            </div>

            <div class="col-6 col-md-3 mb-3">
                <div class="rtp-como-card">
                    <div class="rtp-icon">🏆</div>
                    <h5>Participa en jornadas</h5>
                </div>
            </div>

            <div class="col-6 col-md-3 mb-3">
                <div class="rtp-como-card">
                    <div class="rtp-icon">⭐</div>
                    <h5>Acumula puntos</h5>
                </div>
            </div>

            <div class="col-6 col-md-3 mb-3">
                <div class="rtp-como-card">
                    <div class="rtp-icon">🎁</div>
                    <h5>Gana premios</h5>
                </div>
            </div>

        </div>

    </div>

</div>

@endsection
