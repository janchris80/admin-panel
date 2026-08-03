<?php

namespace App\Models;

use Core\Model;

class Role extends Model
{
    protected static $table = 'roles';

    public function getRoleByName($role)
    {
        return $this->where('name', '=', $role)->first();
    }
}
