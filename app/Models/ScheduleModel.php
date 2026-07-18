<?php

namespace App\Models;

use CodeIgniter\Model;

class ScheduleModel extends Model
{
    protected $table         = 'schedules';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['movie_id', 'theater_id', 'show_date', 'show_time', 'price'];

    public function getUpcoming(): array
    {
        return $this->select(
                'schedules.*, movies.title, movies.synopsis, movies.poster_url, movies.duration_minutes, '
                . 'movies.age_rating, theaters.name AS theater_name, categories.name AS category_name'
            )
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('theaters', 'theaters.id = schedules.theater_id')
            ->join('categories', 'categories.id = movies.category_id')
            ->orderBy('schedules.show_date', 'DESC')
            ->orderBy('schedules.show_time', 'ASC')
            ->findAll();
    }

    public function getByMovie(int $movieId): array
    {
        return $this->select('schedules.*, theaters.name AS theater_name, theaters.total_seats')
            ->join('theaters', 'theaters.id = schedules.theater_id')
            ->where('schedules.movie_id', $movieId)
            ->where('schedules.show_date >=', date('Y-m-d'))
            ->orderBy('schedules.show_date', 'ASC')
            ->orderBy('schedules.show_time', 'ASC')
            ->findAll();
    }

    public function getDetail(int $id): ?array
    {
        return $this->select(
                'schedules.*, movies.title, movies.poster_url, movies.duration_minutes, movies.age_rating, '
                . 'theaters.name AS theater_name, theaters.total_seats, categories.name AS category_name'
            )
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('theaters', 'theaters.id = schedules.theater_id')
            ->join('categories', 'categories.id = movies.category_id')
            ->where('schedules.id', $id)
            ->first();
    }

    public function getAllDetailed(): array
    {
        return $this->select('schedules.*, movies.title, theaters.name AS theater_name')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('theaters', 'theaters.id = schedules.theater_id')
            ->orderBy('schedules.show_date', 'DESC')
            ->orderBy('schedules.show_time', 'DESC')
            ->findAll();
    }
}
