<?php

namespace App\Sesiones;

use Illuminate\Session\DatabaseSessionHandler;

class SesionReplica extends DatabaseSessionHandler
{
    protected function getQuery()
    {
        return $this->connection->table($this->table);
    }
}