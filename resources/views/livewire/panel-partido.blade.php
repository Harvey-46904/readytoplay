
<div class="container-fluid">

    {{-- ESTADO DEL PARTIDO --}}
    <div class="text-center mb-4">

        @if($partido->estado === 'programado')
            <span class="badge badge-secondary p-2">
                PROGRAMADO
            </span>

            <div class="mt-3">
                <button
                    wire:click="iniciar"
                    class="btn btn-primary btn-lg">
                    <i class="voyager-play"></i>
                    Iniciar partido
                </button>
            </div>

        @elseif($partido->estado === 'en_juego')
            <span class="badge badge-success p-2">
                EN JUEGO
            </span>

            <div class="mt-3">
                <button
                    wire:click="finalizar"
                    wire:confirm="¿Estás seguro de finalizar el partido? Se evaluarán todos los pronósticos."
                    class="btn btn-danger btn-lg">
                    <i class="voyager-stop"></i>
                    Finalizar partido
                </button>
            </div>

        @else
            <span class="badge badge-dark p-2">
                PARTIDO FINALIZADO
            </span>

            <div class="alert alert-success mt-3">
                <strong>Partido finalizado.</strong>
                Los pronósticos ya fueron evaluados.
            </div>
        @endif

    </div>

    <div class="row text-center">

        {{-- EQUIPO LOCAL --}}
        <div class="col-md-6 mb-4">

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">
                    <h4>{{ $partido->equipoLocal->nombre }}</h4>
                </div>

                <div class="card-body">

                    @foreach([
                        'goles_local' => 'Goles',
                        'faltas_local' => 'Faltas',
                        'esquinas_local' => 'Esquinas'
                    ] as $campo => $titulo)

                        <div class="mb-4">

                            <h5>{{ $titulo }}</h5>

                            <div class="d-flex justify-content-center align-items-center">

                                <button
                                    wire:click="decrementar('{{ $campo }}')"
                                    class="btn btn-danger btn-lg"
                                    @disabled($partido->estado === 'finalizado')>
                                    -
                                </button>

                                <h2 class="mx-4 mb-0">
                                    {{ $partido->$campo }}
                                </h2>

                                <button
                                    wire:click="incrementar('{{ $campo }}')"
                                    class="btn btn-success btn-lg"
                                    @disabled($partido->estado === 'finalizado')>
                                    +
                                </button>

                            </div>

                        </div>

                    @endforeach

                </div>
            </div>

        </div>

        {{-- EQUIPO VISITANTE --}}
        <div class="col-md-6 mb-4">

            <div class="card shadow-sm">

                <div class="card-header bg-dark text-white">
                    <h4>{{ $partido->equipoVisitante->nombre }}</h4>
                </div>

                <div class="card-body">

                    @foreach([
                        'goles_visitante' => 'Goles',
                        'faltas_visitante' => 'Faltas',
                        'esquinas_visitante' => 'Esquinas'
                    ] as $campo => $titulo)

                        <div class="mb-4">

                            <h5>{{ $titulo }}</h5>

                            <div class="d-flex justify-content-center align-items-center">

                                <button
                                    wire:click="decrementar('{{ $campo }}')"
                                    class="btn btn-danger btn-lg"
                                    @disabled($partido->estado === 'finalizado')>
                                    -
                                </button>

                                <h2 class="mx-4 mb-0">
                                    {{ $partido->$campo }}
                                </h2>

                                <button
                                    wire:click="incrementar('{{ $campo }}')"
                                    class="btn btn-success btn-lg"
                                    @disabled($partido->estado === 'finalizado')>
                                    +
                                </button>

                            </div>

                        </div>

                    @endforeach

                </div>
            </div>

        </div>

    </div>

</div>
