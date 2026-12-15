<?php

namespace App\Actions;

use TCG\Voyager\Actions\AbstractAction;

class EventosPartido extends AbstractAction
{
    public function getTitle()
    {
        return 'Eventos';
    }

    public function getIcon()
    {
        return 'voyager-list';
    }

    public function getPolicy()
    {
        return 'read';
    }

    public function getAttributes()
    {
        return [
            'class' => 'btn btn-sm btn-primary pull-right',
        ];
    }

    public function getDefaultRoute()
    {
        return route('admin.partidos.eventos', [
            'partido' => $this->data->id
        ]);
    }

    public function shouldActionDisplayOnDataType()
    {
        return $this->dataType->slug == 'partidos';
    }
}
