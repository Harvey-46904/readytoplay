@extends('voyager::master')

@section('page_title', 'Historial de puntos')

@section('content')
<div class="page-content container-fluid">

    <h1 class="page-title">
        <i class="voyager-list"></i> Historial de puntos
    </h1>

    <div class="panel panel-bordered">
        <div class="panel-body">

            <h4>{{ $user->name }}</h4>

            <p>
                Correo: {{ $user->email }}
            </p>

            <h3>
                Saldo actual:
                <span class="text-success">
                    {{ $user->puntos }} puntos
                </span>
            </h3>

            <a href="{{ route('admin.puntos.index') }}"
               class="btn btn-default">
                <i class="voyager-angle-left"></i> Volver
            </a>

        </div>
    </div>

    <div class="panel panel-bordered">
        <div class="panel-heading">
            <h3 class="panel-title">Movimientos registrados</h3>
        </div>

        <div class="panel-body table-responsive">

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Motivo</th>
                        <th>Administrador</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($movimientos as $movimiento)
                        <tr>
                            <td>
                                {{ $movimiento->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>{{ $movimiento->tipo }}</td>

                            <td>
                                @if($movimiento->cantidad > 0)
                                    <span class="text-success">
                                        +{{ $movimiento->cantidad }}
                                    </span>
                                @else
                                    <span class="text-danger">
                                        {{ $movimiento->cantidad }}
                                    </span>
                                @endif
                            </td>

                            <td>{{ $movimiento->motivo }}</td>

                            <td>
                                {{ $movimiento->administrador->name ?? 'Sistema' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Este usuario todavía no tiene movimientos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $movimientos->links() }}

        </div>
    </div>

</div>
@stop