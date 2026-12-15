<footer class="bg-dark text-light py-5">
    <div class="container">

        {{-- Columnas principales --}}
        <div class="row text-center text-md-left mb-4">

            <div class="col-md-3 mb-3 col-6">
                <h5 class="green">Productos</h5>
            </div>

            <div class="col-md-3 mb-3 col-6">
                <h5 class="green">Nosotros</h5>
            </div>

            <div class="col-md-3 mb-3 col-6">
                <h5 class="green">Recursos</h5>
            </div>

            <div class="col-md-3 mb-3 col-6 ">
                <h5 class="green">Contacto</h5>
            </div>

        </div>

        <hr class="bg-secondary">

        {{-- Copyright y enlaces legales --}}
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-center">

            <small class="mb-2 mb-md-0">
                &copy; {{ date('Y') }}
               Hache.
                Todos los derechos reservados.
            </small>

            <div>
                <a href="#_" class="text-light mx-2">Política de privacidad</a>
                <a href="#_" class="text-light mx-2">Aviso legal</a>
                <a href="#_" class="text-light mx-2">Términos y condiciones</a>
            </div>

        </div>

    </div>
</footer>
