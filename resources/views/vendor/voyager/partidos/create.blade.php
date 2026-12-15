
@extends('voyager::master')

@section('page_title', 'Crear partido')

@section('content')

<div class="page-content container-fluid">

    <h1 class="page-title">
        <i class="voyager-football"></i>
        Crear partido
    </h1>

    <div class="panel panel-bordered">
        <div class="panel-body">

            <h4>
                Torneo: {{ $torneo->nombre }}
            </h4>
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            <hr>

            <form action="{{ route('admin.torneos.partidos.store', $torneo->id) }}" method="POST">

                @csrf

                <input type="hidden"
                       name="torneo_id"
                       value="{{ $torneo->id }}">

                <div class="form-group">
                    <label>Equipo local</label>

                    <select name="equipo_local_id"
                            class="form-control"
                            required>

                        <option value="">Seleccionar equipo</option>

                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id }}">
                                {{ $equipo->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="form-group">
                    <label>Equipo visitante</label>

                    <select name="equipo_visitante_id"
                            class="form-control"
                            required>

                        <option value="">Seleccionar equipo</option>

                        @foreach($equipos as $equipo)
                            <option value="{{ $equipo->id }}">
                                {{ $equipo->nombre }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="form-group">
                    <label>Fecha y hora</label>

                    <input type="datetime-local"
                           name="fecha_hora"
                           class="form-control"
                           required>
                </div>

                <div class="form-group">
                    <label>Lugar</label>

                    <input type="text"
                           name="lugar"
                           class="form-control">
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="voyager-check"></i>
                    Guardar partido
                </button>

                <a href="{{ route('voyager.torneos.index') }}"
                   class="btn btn-default">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

</div>

@stop
