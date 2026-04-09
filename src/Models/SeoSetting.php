<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class SeoSetting
{
    public static function get(string $key): ?string
    {
        $db = Database::getInstance();
        $stmt = $db->prepare('SELECT setting_value FROM seo_settings WHERE setting_key = :key LIMIT 1');
        $stmt->execute(['key' => $key]);
        $result = $stmt->fetchColumn();
        
        return $result !== false ? $result : null;
    }
}
