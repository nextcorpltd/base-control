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

    /**
     * Motor nativo Postgres de UPSERT (Save OR Update caso conflita com UNIQUE ID)
     */
    public static function set(string $key, ?string $value): void
    {
        $stmt = self::db()->prepare("
            INSERT INTO " . static::getTable() . " (setting_key, setting_value) 
            VALUES (:key, :val) 
            ON CONFLICT (setting_key) DO UPDATE 
            SET setting_value = EXCLUDED.setting_value
        ");
        $stmt->execute(['key' => $key, 'val' => $value]);
    }
}
