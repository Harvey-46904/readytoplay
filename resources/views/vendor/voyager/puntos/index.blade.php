@extends('voyager::master')

@section('page_title', 'Administrar puntos')

@section('content')
<div class="page-content container-fluid">

    <h1 class="page-title">
        <i class="voyager-ticket"></i> Administrar puntos
    </h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Buscador --}}
    <div class="panel panel-bordered">
        <div class="panel-body">
            <form method="GET"
                  action="{{ route('admin.puntos.index') }}"
                  class="row">

                <div class="col-md-8">
                    <input type="text"
                           name="buscar"
                           class="form-control"
                           placeholder="Buscar por nombre o correo..."
                           value="{{ request('buscar') }}">
                </div>

                <div class="col-md-4">
                    <button class="btn btn-primary">
                        <i class="voyager-search"></i> Buscar
                    </button>

                    <a href="{{ route('admin.puntos.index') }}"
                       class="btn btn-default">
                        Limpiar
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Usuarios --}}
    <div class="panel panel-bordered">
        <div class="panel-heading">
            <h3 class="panel-title">Usuarios registrados</h3>
        </div>

        <div class="panel-body table-responsive">

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Correo</th>
                        <th>Puntos disponibles</th>
                        <th>Asignar puntos</th>
                        <th>Historial</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario->name }}</td>

                            <td>{{ $usuario->email }}</td>

                            <td>
                                <span class="label label-success">
                                    {{ $usuario->puntos ?? 0 }} puntos
                                </span>
                            </td>

                            <td style="min-width: 280px;">
                                <form method="POST"
                                      action="{{ route('admin.puntos.asignar', $usuario->id) }}"
                                      class="form-inline">

                                    @csrf

                                    <input type="number"
                                           name="cantidad"
                                           class="form-control"
                                           placeholder="Cantidad"
                                           min="1"
                                           max="10000"
                                           required
                                           style="width: 100px;">

                                    <input type="text"
                                           name="motivo"
                                           class="form-control"
                                           placeholder="Motivo"
                                           maxlength="150"
                                           style="width: 140px;">

                                    <button type="submit"
                                            class="btn btn-success btn-sm">
                                        <i class="voyager-plus"></i>
                                    </button>

                                </form>
                            </td>

                            <td>
                                <a href="{{ route('admin.puntos.historial', $usuario->id) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="voyager-list"></i> Ver
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                No se encontraron usuarios.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="text-center">
                {{ $usuarios->appends(request()->query())->links() }}
            </div>

        </div>
    </div>

</div>
@stop