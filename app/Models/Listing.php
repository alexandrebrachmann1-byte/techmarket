<?php

declare(strict_types=1);

namespace App\Models;

use Core\Model;


final class Listing extends Model
{
    protected static string $table = 'listings';

    public const CONDITIONS = [
        'new' => 'Neuf',
        'like_new' => 'Comme neuf',
        'good' => 'Bon état',
        'fair' => 'État correct',
        'for_parts' => 'Pour pièces'
    ];

    public const SORTS = [
        'newest' => 'l.created_at DESC',
        'oldest' => 'l.created_at ASC',
        'price_asc' => 'l.price ASC',
        'price_desc' => 'l.price DESC'
    ];

    public static function search(string $keyword, int $categoryId, string $condition, float $priceMin, float $priceMax, string $sort): array
    {
        $sql = "SELECT l.id, l.title, l.description, l.price, l.item_condition, l.user_id, l.category_id, l.created_at, l.updated_at, c.name AS category_name 
                FROM listings AS l 
                LEFT JOIN categories AS c 
                ON l.category_id = c.id 
                WHERE l.title LIKE ?";
        $params = ['%' . $keyword . '%'];

        if ($categoryId > 0){
            $sql .= " AND l.category_id = ?";
            $params[] = $categoryId;
        }

        if ($condition !== ''){
            $sql .= " AND l.item_condition = ?";
            $params[] = $condition;
        }

        if ($priceMin > 0){
            $sql .= " AND l.price >= ?";
            $params[] = $priceMin;
        }

        if ($priceMax > 0){
            $sql .= " AND l.price <= ?";
            $params[] = $priceMax;
        }

        $orderBy = self::SORTS[$sort] ?? self::SORTS['newest'];
        $sql .= " ORDER BY " . $orderBy;
        return self::query($sql, $params);
    }

    public static function findWithCategory(int $id): ?array
    {
        $rows = self::query("SELECT l.id, l.title, l.description, l.price, l.item_condition, l.user_id, l.category_id, l.created_at, l.updated_at, c.name AS category_name 
                            FROM listings AS l 
                            LEFT JOIN categories AS c 
                            ON l.category_id = c.id 
                            WHERE l.id = ?", [$id]); 
        return $rows[0] ?? null;
    }

}
