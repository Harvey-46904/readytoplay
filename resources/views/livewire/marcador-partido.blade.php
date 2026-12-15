
<div wire:poll.2s.visible>

    <div class="container py-4">

        {{-- INFORMACION DEL TORNEO --}}
        <div class="text-center mb-4">

            <h1 class=" green">
                {{ $partido->torneo->nombre ?? 'Partido' }}
            </h1>

            <span class="badge badge-secondary">
                {{ ucfirst(str_replace('_', ' ', $partido->estado)) }}
            </span>

        </div>

        {{-- MARCADOR --}}
        <div class="card shadow">

            <div class="card-body">

                <div class="row align-items-center text-center">

                    {{-- LOCAL --}}
                    <div class="col-5">

                        <h5 class="font-weight-bold">
                            {{ $partido->equipoLocal->nombre }}
                        </h5>

                        <h1 class="display-3 font-weight-bold text-primary">
                            {{ $partido->goles_local }}
                        </h1>

                    </div>

                    {{-- VS --}}
                    <div class="col-2">
                        <h4 class="text-muted">VS</h4>
                    </div>

                    {{-- VISITANTE --}}
                    <div class="col-5">

                        <h5 class="font-weight-bold">
                            {{ $partido->equipoVisitante->nombre }}
                        </h5>

                        <h1 class="display-3 font-weight-bold text-primary">
                            {{ $partido->goles_visitante }}
                        </h1>

                    </div>

                </div>

            </div>

        </div>
        
        {{-- ESTADISTICAS --}}
        <div class="row mt-4 text-center">

            {{-- FALTAS --}}
            <div class="col-6 mb-3">

                <div class="card h-100">
                    <div class="card-header">
                        <strong>FALTAS</strong>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-6">
                                <h3>{{ $partido->faltas_local }}</h3>
                                <small>
                                    {{ $partido->equipoLocal->nombre }}
                                </small>
                            </div>

                            <div class="col-6">
                                <h3>{{ $partido->faltas_visitante }}</h3>
                                <small>
                                    {{ $partido->equipoVisitante->nombre }}
                                </small>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            {{-- ESQUINAS --}}
            <div class="col-6 mb-3">

                <div class="card h-100">
                    <div class="card-header">
                        <strong>ESQUINAS</strong>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-6">
                                <h3>{{ $partido->esquinas_local }}</h3>
                                <small>
                                    {{ $partido->equipoLocal->nombre }}
                                </small>
                            </div>

                            <div class="col-6">
                                <h3>{{ $partido->esquinas_visitante }}</h3>
                                <small>
                                    {{ $partido->equipoVisitante->nombre }}
                                </small>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

        </div>

        <p class="text-center text-muted mt-3">
            <small>
                Marcador actualizado automáticamente.
            </small>
        </p>

    </div>

</div>
