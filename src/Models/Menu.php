<?php

namespace App\Models;

use App\Core\Model;

class Menu extends Model
{
    protected static string $table = 'menus';

    /**
     * Traz todos os menus organizados pela sua prioridade imposta pelo administrador
     */
    public static function allSorted(): array
    {
        $stmt = self::db()->query("SELECT * FROM " . static::$table . " ORDER BY sort_order ASC, id ASC");
        return $stmt->fetchAll() ?: [];
    }
}
