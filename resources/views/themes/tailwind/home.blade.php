@extends('theme::layouts.app')

@section('content')



<!-- HERO -->


<section id="inicio">

    @if($banners->count() > 0)

        <div id="heroCarousel"
             class="carousel slide carousel-fade"
             data-ride="carousel"
             data-interval="5000"
             data-pause="hover">

            <!-- Indicadores dinámicos -->
            <ol class="carousel-indicators">
                @foreach($banners as $key => $banner)
                    <li data-target="#heroCarousel"
                        data-slide-to="{{ $key }}"
                        class="{{ $key == 0 ? 'active' : '' }}">
                    </li>
                @endforeach
            </ol>

            <div class="carousel-inner">

                @foreach($banners as $key => $banner)

                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">

                        <div class="hero-slide"
                             style="background-image: url('{{ Voyager::image($banner->imagen) }}');">

                            <div class="hero-overlay"></div>

                            <div class="container hero-content text-center">

                                @if($banner->texto_principal)
                                    <h1>
                                        {{ $banner->texto_principal }}
                                    </h1>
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
                                       class="btn btn-green btn-lg px-5">
                                        {{ $banner->texto_boton }}
                                    </a>
                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

            <!-- Flechas -->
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

    @endif

</section>



<!-- FEATURES -->
<section class="py-5 bg-black" id="ranking">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="section-title green">Sistema Deportivo Inteligente</h2>
      <p>Todo lo que necesitas para gestionar y seguir competencias locales.</p>
    </div>

    <div class="row g-4">

      <div class="col-md-6 col-lg-3">
        <div class="card card-custom text-center p-4">
          <i class="bi bi-trophy-fill green fs-1"></i>
          <h4 class="mt-3 green">Clasificación de Jugadores</h4>
          <p class="text-light">Ranking actualizado de los mejores jugadores según rendimiento.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card card-custom text-center p-4">
          <i class="bi bi-person-badge-fill green fs-1"></i>
          <h4 class="mt-3 green">Clasificación de Árbitros</h4>
          <p class="text-light">Evaluación y puntuación de árbitros en tiempo real.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card card-custom text-center p-4">
          <i class="bi bi-star-fill green fs-1"></i>
          <h4 class="mt-3 green">Puntuación de Jugadores</h4>
          <p class="text-light">Sistema moderno de puntuaciones y estadísticas deportivas.</p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="card card-custom text-center p-4">
          <i class="bi bi-shield-fill-exclamation green fs-1"></i>
          <h4 class="mt-3 green">Control de Sanciones</h4>
          <p class="text-light">Registro y seguimiento de sanciones disciplinarias.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="position-relative py-5 overflow-hidden" id="proceso">

  <!-- Imagen fondo -->


  <!-- Capa oscura -->
  <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-75"></div>

  <!-- Contenido -->
  <div class="container position-relative" style="z-index: 2;">

    <div class="text-center text-white mb-5">
      <h2 class="display-4 fw-bold">
        PROCESO <span style="color:#00ff88;">READY TO PLAY</span>
      </h2>

      <p class="lead">
        Control inteligente para jugadores, árbitros y torneos.
      </p>
    </div>

    <img src="{{ Voyager::image('img/proceso.png') }}" class="" alt="Proceso Ready To Play">

  </div>

</section>

<!-- VOTACIONES -->
<section class="py-5 fondo-contenedor" id="votaciones">
  <div class="container">
    <div class="row align-items-center">

      <div class="col-lg-6">
        <h2 class="section-title green">Vota por tu Jugador Favorito</h2>
        <p>
          Los usuarios pueden participar activamente votando por los mejores
          jugadores de la temporada.
        </p>

        <button class="btn btn-green btn-lg mt-3">
          Votar Ahora
        </button>
      </div>

      <div class="col-lg-6 text-center mt-4 mt-lg-0">
        <img src="{{ Voyager::image('img/jugador.png') }}" class="img-fluid rounded shadow" alt="Jugador">
      </div>

    </div>
    <div class="row align-items-center">
      <div class="col-lg-6 text-center mt-4 mt-lg-0">
        <img src="{{ Voyager::image('img/arbitro.png') }}" class="img-fluid rounded shadow" alt="Jugador">
      </div>
      <div class="col-lg-6">
        <h2 class="section-title green">Vota por el arbitro</h2>
        <p>
          Los usuarios pueden participar activamente votando por el arbitro
        </p>

        <button class="btn btn-green btn-lg mt-3">
          Votar Ahora
        </button>
      </div>



    </div>
  </div>
</section>




<!-- CONTACTO -->

<section class="py-5 bg-black text-center" id="contacto">
    <div class="container py-4">

        <div class="mx-auto" style="max-width: 750px;">

            <span class="green fw-bold text-uppercase small">
                ¡Hagamos equipo!
            </span>

            <h2 class="display-5 fw-bold text-white mt-3 mb-4">
                ¿Tienes un torneo o equipo?
                <span class="green">Queremos conocerlo.</span>
            </h2>

            <p class="text-white-50 fs-5 mb-4">
                En ReadytoPlay queremos impulsar el deporte y conectar
                a jugadores, equipos y organizadores.
                Escríbenos y descubre cómo llevar tu torneo o equipo
                al siguiente nivel.
            </p>

            <a href="https://wa.me/573024352326?text=Hola%2C%20quiero%20conocer%20m%C3%A1s%20sobre%20ReadytoPlay.%20Me%20interesa%20registrar%20mi%20torneo%20o%20equipo."
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-green btn-lg px-5 py-3 rounded-pill fw-bold">

                <i class="bi bi-whatsapp me-2"></i>
                Hablemos por WhatsApp

            </a>

            <p class="text-secondary small mt-3 mb-0">
                Estamos listos para ayudarte a comenzar.
            </p>

        </div>

    </div>
</section>


@endsection