<?php

namespace App\Observers;

use App\Models\JugadorLevel;
use TCG\Voyager\Models\Role;
use Illuminate\Support\Facades\DB;
class JugadorLevelObserver
{
    /**
     * Handle the JugadorLevel "created" event.
     */
     public function created(JugadorLevel $jugadorLevel): void
    {
        $userId = $jugadorLevel->user_id;

        $rol = Role::where('name', 'Jugadores')->first();

        if (!$rol) {
            return;
        }

        DB::table('user_roles')->updateOrInsert(
            [
                'user_id' => $userId,
                'role_id' => $rol->id,
            ],
            [
                'user_id' => $userId,
                'role_id' => $rol->id,
            ]
        );
    }

    /**
     * Handle the JugadorLevel "updated" event.
     */
    public function updated(JugadorLevel $jugadorLevel): void
    {
        //
    }

    /**
     * Handle the JugadorLevel "deleted" event.
     */
    public function deleted(JugadorLevel $jugadorLevel): void
    {
        //
    }

    /**
     * Handle the JugadorLevel "restored" event.
     */
    public function restored(JugadorLevel $jugadorLevel): void
    {
        //
    }

    /**
     * Handle the JugadorLevel "force deleted" event.
     */
    public function forceDeleted(JugadorLevel $jugadorLevel): void
    {
        //
    }
}
