<?php

namespace App\Models;

use Core\Model;

class User extends Model
{
    protected $table = 'users';

    public function getUserByEmail($email)
    {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE email = ?", [$email]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public static function users()
    {
        return (new User)->getAll();
    }
}
