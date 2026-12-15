<?php

namespace App\Actions;

use TCG\Voyager\Actions\AbstractAction;

class CrearJornadas extends AbstractAction
{
    public function getTitle()
    {
        return 'Sorteos';
    }

    public function getIcon()
    {
        return 'voyager-ticket';
    }

    public function getPolicy()
    {
        return null;
    }

    public function getAttributes()
    {
        return [];
    }

    public function getDefaultRoute()
    {
        return route(
            'admin.torneos.jornadas.index',
            $this->data->id
        );
    }

    public function shouldActionDisplayOnDataType()
    {
        return $this->dataType->slug == 'torneos';
    }
}