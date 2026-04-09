<?php

namespace App\Models;

use App\Core\Model;

class SeoSetting extends Model
{
    protected static string $table = 'seo_settings';

    public static function get(string $key): ?string
    {
        $stmt = self::db()->prepare('SELECT setting_value FROM ' . static::getTable() . ' WHERE setting_key = :key LIMIT 1');
        $stmt->execute(['key' => $key]);
        $result = $stmt->fetchColumn();
        
        return $result !== false ? (string)$result : null;
    }
}
