<?php

namespace App\Models;

use App\Core\Model;

class Post extends Model
{
    protected static string $table = 'posts';

    public static function findBySlug(string $slug): ?array
    {
        $stmt = self::db()->prepare("SELECT * FROM " . static::$table . " WHERE slug = :slug LIMIT 1");
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }
    
    /**
     * Organiza pelo artigo mais recente e omite rascunhos.
     */
    public static function allPublishedSorted(): array
    {
        $stmt = self::db()->query("SELECT * FROM " . static::$table . " WHERE published_at IS NOT NULL ORDER BY published_at DESC");
        return $stmt->fetchAll() ?: [];
    }
}
