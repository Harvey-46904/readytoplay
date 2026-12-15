<?php

namespace App\Actions;

use TCG\Voyager\Actions\AbstractAction;

class CrearPartido extends AbstractAction
{
    public function getTitle()
    {
        return 'Crear partido';
    }

    public function getIcon()
    {
        return 'voyager-plus';
    }

    public function getPolicy()
    {
        return 'read';
    }

    public function getAttributes()
    {
        return [
            'class' => 'btn btn-sm btn-success pull-right',
        ];
    }

    public function getDefaultRoute()
    {
        return route('admin.torneos.partidos.create', [
            'torneo' => $this->data->id
        ]);
    }

    public function shouldActionDisplayOnDataType()
    {
        return $this->dataType->slug == 'torneos';
    }
}
