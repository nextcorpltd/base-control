<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected static string $table = 'users';

    /**
     * Resgata um array associativo do utlizador fornecido pelo email (único)
     */
    public static function findByEmail(string $email): ?array
    {
        $stmt = self::db()->prepare("SELECT * FROM " . static::getTable() . " WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $result = $stmt->fetch();
        
        return $result !== false ? $result : null;
    }
}
