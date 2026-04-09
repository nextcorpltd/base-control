<?php

namespace App\Core;

use PDO;

abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';

    /**
     * Retorna a instância do banco de dados (Singleton herdado)
     */
    protected static function db(): PDO
    {
        return Database::getInstance();
    }

    /**
     * Tenta classificar o nome da tabela com base no nome do Modelo se estiver vazio.
     * Ex: Page viraria 'pages'
     */
    protected static function getTable(): string
    {
        if (!empty(static::$table)) {
            return static::$table;
        }
        
        $parts = explode('\\', static::class);
        $className = end($parts);
        return strtolower($className) . 's';
    }

    /**
     * Retorna todos os registos da tabela
     * Retorna ARRAY ou ARRAY VAZIO
     */
    public static function all(): array
    {
        $table = static::getTable();
        $stmt = static::db()->query("SELECT * FROM {$table}");
        return $stmt->fetchAll();
    }

    /**
     * Encontra um registro através da sua Key principal Primária
     * Retorna o Array do elemento ou Null se não encontrado
     */
    public static function find(int $id): ?array
    {
        $table = static::getTable();
        $pk = static::$primaryKey;
        
        $stmt = static::db()->prepare("SELECT * FROM {$table} WHERE {$pk} = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        
        return $result !== false ? $result : null;
    }

    /**
     * Cria um novo registro passando chaves array => valores
     * Retorna um booleano do sucesso ou erro
     */
    public static function create(array $data): bool
    {
        $table = static::getTable();
        $columns = implode(', ', array_keys($data));
        
        // Retorna ex: :nome, :slug, :etc para o bind value seguro do PDO
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        
        $stmt = static::db()->prepare($sql);
        return $stmt->execute($data);
    }

    /**
     * Atualiza os campos do registo mapeando array dinamicamente
     */
    public static function update(int $id, array $data): bool
    {
        $table = static::getTable();
        $pk = static::$primaryKey;
        
        $setParts = [];
        foreach (array_keys($data) as $key) {
            $setParts[] = "{$key} = :{$key}";
        }
        $setSql = implode(', ', $setParts);
        
        $sql = "UPDATE {$table} SET {$setSql} WHERE {$pk} = :id";
        
        $stmt = static::db()->prepare($sql);
        $data['id'] = $id; 
        return $stmt->execute($data);
    }

    /**
     * Apaga a linha nativamente a partir de um valor da Key Absoluta
     */
    public static function delete(int $id): bool
    {
        $table = static::getTable();
        $pk = static::$primaryKey;
        
        $stmt = static::db()->prepare("DELETE FROM {$table} WHERE {$pk} = :id");
        return $stmt->execute(['id' => $id]);
    }
}
