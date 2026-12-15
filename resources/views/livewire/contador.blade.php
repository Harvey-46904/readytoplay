<div class="text-center p-4">

    <h2>Contador: {{ $contador }}</h2>

    <button wire:click="incrementar" class="btn btn-success">
        +
    </button>

    <button wire:click="decrementar" class="btn btn-danger">
        -
    </button>

</div>