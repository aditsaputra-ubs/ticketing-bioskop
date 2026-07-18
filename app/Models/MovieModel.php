<?php

namespace App\Models;

use CodeIgniter\Model;

class MovieModel extends Model
{
    protected $table         = 'movies';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'category_id',
        'title',
        'synopsis',
        'duration_minutes',
        'age_rating',
        'poster_url',
    ];

    public function getAllWithCategory(): array
    {
        return $this->select('movies.*, categories.name AS category_name')
            ->join('categories', 'categories.id = movies.category_id')
            ->orderBy('movies.created_at', 'DESC')
            ->findAll();
    }

    public function getWithCategory(int $id): ?array
    {
        return $this->select('movies.*, categories.name AS category_name')
            ->join('categories', 'categories.id = movies.category_id')
            ->where('movies.id', $id)
            ->first();
    }
}
