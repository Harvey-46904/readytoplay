<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Partido;
use App\Services\EvaluarPronosticos;
use Illuminate\Support\Facades\DB;

class PanelPartido extends Component
{
    public $partido;

    protected $allowedFields = [
        'goles_local',
        'goles_visitante',
        'faltas_local',
        'faltas_visitante',
        'esquinas_local',
        'esquinas_visitante',
    ];

    public function mount($partido)
    {
        $this->partido = Partido::findOrFail($partido);
    }

    public function incrementar($campo)
    {
        $this->actualizarContador($campo, 1);
    }

    public function decrementar($campo)
    {
        $this->actualizarContador($campo, -1);
    }

    private function actualizarContador($campo, $cantidad)
    {
        if (!in_array($campo, $this->allowedFields)) {
            return;
        }

        DB::transaction(function () use ($campo, $cantidad) {

            $partido = Partido::where('id', $this->partido->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($partido->estado === 'finalizado') {
                return;
            }

            $nuevoValor = max(0, $partido->$campo + $cantidad);

            $partido->$campo = $nuevoValor;
            $partido->save();

            $this->partido = $partido->fresh();
        });
    }

    /**
     * Iniciar el partido.
     */
    public function iniciar()
    {
        $partido = Partido::findOrFail($this->partido->id);

        if ($partido->estado !== 'programado') {
            return;
        }

        $partido->update([
            'estado' => 'en_juego',
        ]);

        $this->partido = $partido->fresh();
    }

    /**
     * Finalizar y evaluar los pronósticos.
     */
    public function finalizar()
    {
        DB::transaction(function () {

            $partido = Partido::where('id', $this->partido->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($partido->estado !== 'en_juego') {
                return;
            }

            $partido->update([
                'estado' => 'finalizado',
            ]);

            app(EvaluarPronosticos::class)->evaluar($partido);

            $this->partido = $partido->fresh();
        });
    }

    public function render()
    {
        return view('livewire.panel-partido');
    }
}