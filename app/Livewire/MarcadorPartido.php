<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Partido;

class MarcadorPartido extends Component
{
    public $partidoId;

    public function mount($partido)
    {
        $this->partidoId = $partido;
    }

    public function render()
    {
        $partido = Partido::with([
            'equipoLocal',
            'equipoVisitante',
            'torneo'
        ])->findOrFail($this->partidoId);

        return view('livewire.marcador-partido', [
            'partido' => $partido
        ]);
    }
}
