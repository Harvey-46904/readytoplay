@extends('theme::layouts.app')

@section('content')

<div class="py-20">
    <div class="sm:mx-auto sm:w-full sm:max-w-5xl">

        <h1 class="max-w-md text-4xl font-extrabold green sm:mx-auto lg:max-w-none lg:text-5xl sm:text-center">
            Torneo: {{$torneo->nombre}}</h1>


    </div>


</div>
<div class="container">
    <div class="row">
        <div class="col-md-4 text-center">
            <h1>equipo</h1>
            <h2 class="green">{{$equipo->nombre}}</h2>
            <img src="{{ Voyager::image($equipo->logo) }}" class="card-img-top " style="" alt="{{ $equipo->nombre }}">
        </div>
        <div class="col-md-8">
            <div class="row text-center">
                <h1>Jugadores</h1>
            </div>

            <div class="row">

         
            @foreach($jugadores as $user)
            <div class="col-md-5 col-11 mx-1 my-2 py-2">
                <div class="row tarjeta-fondo-jugador">
                    <div class="col-md-7 col-6">
                        <div class="row">
                            <div class="col-md-12 justify-content-center align-items-center text-center">
                                <img src="{{ Voyager::image('img/logojugador.png') }}" class="mi-imagen" alt="...">
                                <br>
                                @php
                                $nombreCompleto = explode(' ', trim($user->name));

                                if(count($nombreCompleto) >= 4){
                                // Harvey Eduardo Riascos Benavides
                                $primerNombre = $nombreCompleto[0];
                                $apellido = $nombreCompleto[2];
                                }elseif(count($nombreCompleto) == 3){
                                // Harvey Eduardo Riascos
                                $primerNombre = $nombreCompleto[0];
                                $apellido = $nombreCompleto[2];
                                }elseif(count($nombreCompleto) == 2){
                                // Harvey Riascos
                                $primerNombre = $nombreCompleto[0];
                                $apellido = $nombreCompleto[1];
                                }else{
                                // Solo Harvey
                                $primerNombre = $nombreCompleto[0];
                                $apellido = '';
                                }
                                @endphp

                                <h2 class="title text-white">
                                    {{ strtoupper($primerNombre) }}
                                </h2>

                                <h2 class="title" style="color:#00ff88;">
                                    {{ strtoupper($apellido) }}
                                </h2>

                            </div>
                        </div>


                    </div>
                    <div class="col-md-5 col-6">
                        <div class="row justify-content-center align-items-center">
                            <div class="col-md-12">
                                <img id="preview" src="{{ Voyager::image($user->avatar) }}" class="mi-imagen">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
   </div>
        </div>
    </div>
</div>




@endsection