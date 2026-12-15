@extends('voyager::master')

@section('page_title', 'Formador')

@section('content')
<style>
    .contenedor-equipos {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
        align-items: stretch;
    }

    .tarjeta-equipo {
        width: 100%;
        min-width: 0;
        height: 100%;
        margin: 0;
    }

    /* Tablets */
    @media (max-width: 991px) {
        .contenedor-equipos {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* Celulares */
    @media (max-width: 600px) {
        .contenedor-equipos {
            grid-template-columns: 1fr;
        }
    }

    .encabezado-rango {
        cursor: pointer;
        padding: 10px;
        background: #f5f5f5;
        border-radius: 5px;
        margin-bottom: 5px;
    }

    .encabezado-rango:hover {
        background: #e9e9e9;
    }

    .icon-rango {
        transition: transform 0.2s;
    }

    .rango-toggle.abierto .icon-rango {
        transform: rotate(90deg);
    }

    .contenido-rango {
        padding: 8px 12px;
    }
</style>



<div class="page-content">
    <div class="container-fluid">

        <h1 class="page-title">
            <i class="voyager-study"></i> Formador de equipos
        </h1>

        <form action="{{ route('voyager.formador.generar') }}" method="POST">

            @csrf

            <div class="panel panel-bordered">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="voyager-trophy"></i>
                        Información del torneo
                    </h3>
                </div>

                <div class="panel-body">

                    <div class="row">
                        <div class="col-md-6">
                            <label>Nombre del torneo</label>
                            <input type="text" name="nombre" class="form-control"
                                value="{{ old('nombre', $datosTorneo['nombre'] ?? '') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label>Categoría</label>
                            <input type="text" name="categoria" class="form-control"
                                value="{{ old('categoria', $datosTorneo['categoria'] ?? '') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label>Fecha de inicio</label>
                            <input type="date" name="fecha_inicio" class="form-control"
                                value="{{ old('fecha_inicio', $datosTorneo['fecha_inicio'] ?? '') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label>Número de equipos</label>
                            <input type="number" name="numero_equipos" class="form-control" min="2" max="20"
                                value="{{ old('numero_equipos', $numeroEquipos ?? 2) }}" required>
                        </div>

                        <div class="col-md-12">
                            <label>Información del torneo</label>
                            <textarea name="informacion" class="form-control"
                                rows="3">{{ old('informacion', $datosTorneo['informacion'] ?? '') }}</textarea>
                        </div>

                    </div>

                </div>
            </div>

            <div class="panel panel-bordered">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="voyager-people"></i>
                        Seleccionar jugadores
                    </h3>
                </div>

                <div class="panel-body">

                    <p>
                        Selecciona los jugadores que participarán
                        en la distribución.
                    </p>

                    @error('jugadores')
                    <div class="alert alert-danger">
                        {{ $message }}
                    </div>
                    @enderror

                    @error('jugadores.*')
                    <div class="alert alert-danger">
                        {{ $message }}
                    </div>
                    @enderror

                    <select name="jugadores[]" class="form-control" multiple size="12" required>

                        @foreach($jugadores as $jugador)

                        <option value="{{ $jugador->id }}" {{ in_array($jugador->id, old('jugadores', $seleccionados ??
                            [])) ? 'selected' : '' }}>

                            {{ $jugador->name }}
                            — Nivel {{ $jugador->level }}

                        </option>

                        @endforeach

                    </select>

                    <small class="text-muted">
                        Puedes seleccionar varios jugadores manteniendo
                        presionada la tecla CTRL.
                    </small>

                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">
                <i class="voyager-refresh"></i>
                Generar equipos
            </button>

        </form>


        @if(isset($equiposGenerados))

        <hr>

        <h2>
            <i class="voyager-trophy"></i>
            Resultado de la distribución
        </h2>

        <div class="alert alert-success">
            Se han distribuido {{ count($seleccionados) }}
            jugadores en {{ count($equiposGenerados) }} equipos.
            Puedes mover jugadores entre equipos antes de confirmar.
        </div>


        <div id="contenedor-equipos" class="contenedor-equipos">

            @foreach($equiposGenerados as $indiceEquipo => $equipo)

            <div class="panel panel-bordered tarjeta-equipo" data-equipo="{{ $indiceEquipo }}">

                <div class="panel-heading">
                    <h3 class="panel-title">
                        {{ $equipo['nombre'] }}
                    </h3>
                </div>

                <div class="panel-body">

                    <h4>
                        Nivel total:
                        <strong class="total-nivel">
                            {{ $equipo['total_level'] }}
                        </strong>
                    </h4>

                    <h4>
                        Jugadores:
                        <strong class="total-jugadores">
                            {{ count($equipo['jugadores']) }}
                        </strong>
                    </h4>

                    <hr>

                    <div class="lista-jugadores" data-lista="{{ $indiceEquipo }}">

                        @foreach($equipo['jugadores'] as $jugador)

                        <div class="jugador-item well well-sm" data-user-id="{{ $jugador['id'] }}"
                            data-level="{{ $jugador['level'] }}" style="margin-bottom: 8px;">

                            <div class="row">

                                <div class="col-xs-7">
                                    <strong>{{ $jugador['name'] }}</strong>
                                    <br>

                                    <span class="label label-primary">
                                        Nivel {{ $jugador['level'] }}
                                    </span>
                                </div>

                                <div class="col-xs-5 text-right">
                                    <button type="button" class="btn btn-default btn-xs btn-mover">
                                        <i class="voyager-move"></i> Mover
                                    </button>
                                </div>

                            </div>

                            <div class="panel-mover" style="display:none; margin-top:10px;">

                                <label>Destino:</label>

                                <select class="form-control selector-equipo" data-equipo-actual="{{ $indiceEquipo }}">

                                    @foreach($equiposGenerados as $destino => $otroEquipo)

                                    @if($destino != $indiceEquipo)
                                    <option value="{{ $destino }}">
                                        {{ $otroEquipo['nombre'] }}
                                    </option>
                                    @endif

                                    @endforeach

                                </select>

                                <div class="text-right" style="margin-top:8px;">

                                    <button type="button" class="btn btn-default btn-xs btn-cancelar">
                                        Cancelar
                                    </button>

                                    <button type="button" class="btn btn-primary btn-xs btn-confirmar">
                                        Confirmar movimiento
                                    </button>

                                </div>

                            </div>

                        </div>

                        @endforeach

                    </div>

                </div>

            </div>

            @endforeach

        </div>


        <div class="alert alert-info">
            <i class="voyager-info-circled"></i>
            Los cambios son temporales. Todavía no se ha guardado
            la formación en la base de datos.
        </div>
        <form id="form-guardar" action="{{ route('formador.guardar') }}" method="POST" style="margin-top: 25px;">

            @csrf

            <input type="hidden" name="nombre" value="{{ $datosTorneo['nombre'] }}">

            <input type="hidden" name="informacion" value="{{ $datosTorneo['informacion'] ?? '' }}">

            <input type="hidden" name="categoria" value="{{ $datosTorneo['categoria'] }}">

            <input type="hidden" name="fecha_inicio" value="{{ $datosTorneo['fecha_inicio'] }}">

            <input type="hidden" name="numero_equipos" value="{{ count($equiposGenerados) }}">

            <input type="hidden" name="jugadores_seleccionados" value="{{ json_encode(array_values($seleccionados)) }}">

            <input type="hidden" name="formacion" id="formacion">

            <button type="submit" class="btn btn-success btn-lg">
                <i class="voyager-save"></i>
                Guardar formación
            </button>

        </form>
        @endif


    </div>
</div>


@if(isset($equiposGenerados))

<script>
    document.addEventListener('DOMContentLoaded', function () {

    const contenedor = document.getElementById('contenedor-equipos');

    if (!contenedor) return;

    // Determinar el rango según el nivel.
    function obtenerRango(nivel) {

        if (nivel >= 9) return 'A';
        if (nivel >= 7) return 'B';
        if (nivel >= 5) return 'C';
        if (nivel >= 3) return 'D';

        return 'E';
    }

    // Recalcular estadísticas de un equipo.
    function actualizarEquipo(equipo) {

        const lista = equipo.querySelector('.lista-jugadores');

        const jugadores = lista.querySelectorAll('.jugador-item');

        let totalNivel = 0;

        let rangos = {
            A: 0,
            B: 0,
            C: 0,
            D: 0,
            E: 0
        };

        jugadores.forEach(function (jugador) {

            const nivel = parseInt(jugador.dataset.level);

            totalNivel += nivel;

            const rango = obtenerRango(nivel);

            rangos[rango]++;

        });

        // Actualizar nivel total.
        equipo.querySelector('.total-nivel').textContent = totalNivel;

        // Actualizar cantidad de jugadores.
        equipo.querySelector('.total-jugadores').textContent = jugadores.length;

        // Actualizar composición por rangos.
        Object.keys(rangos).forEach(function (rango) {

            const elemento = equipo.querySelector(
                '.total-rango[data-rango="' + rango + '"]'
            );

            if (elemento) {
                elemento.textContent = rangos[rango];
            }

        });

    }

    // Detectar movimientos.
    
// Detectar acciones dentro de los equipos.

contenedor.addEventListener('click', function (event) {

    const botonMover = event.target.closest('.btn-mover');
    const botonCancelar = event.target.closest('.btn-cancelar');
    const botonConfirmar = event.target.closest('.btn-confirmar');

    if (botonMover) {

        const jugador = botonMover.closest('.jugador-item');
        const panel = jugador.querySelector('.panel-mover');
        const selector = jugador.querySelector('.selector-equipo');

        // Obtener el equipo donde está actualmente.
        const tarjetaActual = jugador.closest('.tarjeta-equipo');

        const equipoActual = tarjetaActual.dataset.equipo;

        // Actualizar referencia del equipo actual.
        selector.dataset.equipoActual = equipoActual;

        // Reconstruir las opciones.
        selector.innerHTML = '';

        contenedor.querySelectorAll('.tarjeta-equipo').forEach(function (equipo) {

            const indice = equipo.dataset.equipo;

            if (indice !== equipoActual) {

                const nombre = equipo.querySelector('.panel-title').textContent.trim();

                const opcion = document.createElement('option');

                opcion.value = indice;
                opcion.textContent = nombre;

                selector.appendChild(opcion);

            }

        });

        panel.style.display = 'block';
        botonMover.style.display = 'none';

    }

    if (botonCancelar) {

        const jugador = botonCancelar.closest('.jugador-item');

        jugador.querySelector('.panel-mover').style.display = 'none';
        jugador.querySelector('.btn-mover').style.display = 'inline-block';

    }

    if (botonConfirmar) {

        const jugador = botonConfirmar.closest('.jugador-item');
        const selector = jugador.querySelector('.selector-equipo');

        const equipoActual = selector.dataset.equipoActual;
        const equipoDestino = selector.value;

        if (equipoActual === equipoDestino) return;

        const origen = contenedor.querySelector(
            '.tarjeta-equipo[data-equipo="' + equipoActual + '"]'
        );

        const destino = contenedor.querySelector(
            '.tarjeta-equipo[data-equipo="' + equipoDestino + '"]'
        );

        if (!origen || !destino) return;

        destino.querySelector('.lista-jugadores').appendChild(jugador);

        selector.dataset.equipoActual = equipoDestino;

        jugador.querySelector('.panel-mover').style.display = 'none';
        jugador.querySelector('.btn-mover').style.display = 'inline-block';

        actualizarEquipo(origen);
        actualizarEquipo(destino);

    }

});



});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

    const formulario = document.getElementById('form-guardar');

    if (!formulario) return;

    formulario.addEventListener('submit', function (event) {

        const equipos = [];

        document.querySelectorAll('#contenedor-equipos .tarjeta-equipo')
            .forEach(function (tarjeta) {

                const jugadores = [];

                tarjeta.querySelectorAll('.jugador-item').forEach(function (jugador) {
                    jugadores.push(parseInt(jugador.dataset.userId));
                });

                equipos.push({
                    nombre: tarjeta.querySelector('.panel-title').textContent.trim(),
                    jugadores: jugadores
                });

            });

        document.getElementById('formacion').value = JSON.stringify(equipos);

    });

});
</script>
@endif

@stop