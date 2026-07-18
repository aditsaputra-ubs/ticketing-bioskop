<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_code',
        'user_id',
        'schedule_id',
        'total_tickets',
        'total_amount',
        'status',
    ];

    public function getByUser(int $userId, ?int $limit = null): array
    {
        $builder = $this->select(
                'bookings.*, movies.title, schedules.show_date, schedules.show_time, '
                . 'theaters.name AS theater_name, payments.status AS payment_status'
            )
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('theaters', 'theaters.id = schedules.theater_id')
            ->join('payments', 'payments.booking_id = bookings.id', 'left')
            ->where('bookings.user_id', $userId)
            ->orderBy('bookings.created_at', 'DESC');

        if ($limit !== null) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }

    public function getAllDetailed(?int $limit = null): array
    {
        $builder = $this->select(
                'bookings.*, users.name AS customer_name, users.email, movies.title, '
                . 'schedules.show_date, schedules.show_time, theaters.name AS theater_name, '
                . 'payments.status AS payment_status'
            )
            ->join('users', 'users.id = bookings.user_id')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('theaters', 'theaters.id = schedules.theater_id')
            ->join('payments', 'payments.booking_id = bookings.id', 'left')
            ->orderBy('bookings.created_at', 'DESC');

        if ($limit !== null) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }

    public function getDetail(int $id): ?array
    {
        $booking = $this->select(
                'bookings.*, users.name AS customer_name, users.email, movies.title, movies.poster_url, '
                . 'schedules.show_date, schedules.show_time, schedules.price, theaters.name AS theater_name, '
                . 'payments.id AS payment_id, payments.method AS payment_method, payments.proof_file, '
                . 'payments.status AS payment_status, payments.paid_at'
            )
            ->join('users', 'users.id = bookings.user_id')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('theaters', 'theaters.id = schedules.theater_id')
            ->join('payments', 'payments.booking_id = bookings.id', 'left')
            ->where('bookings.id', $id)
            ->first();

        if (! $booking) {
            return null;
        }

        $seatModel = new BookingSeatModel();
        $seats     = $seatModel->select('seat_number')
            ->where('booking_id', $id)
            ->orderBy('seat_number', 'ASC')
            ->findAll();

        $booking['seats'] = array_column($seats, 'seat_number');

        return $booking;
    }

    public function getReport(string $from, string $to): array
    {
        return $this->select(
                'bookings.*, users.name AS customer_name, movies.title, schedules.show_date, '
                . 'schedules.show_time, theaters.name AS theater_name, payments.status AS payment_status'
            )
            ->join('users', 'users.id = bookings.user_id')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('theaters', 'theaters.id = schedules.theater_id')
            ->join('payments', 'payments.booking_id = bookings.id', 'left')
            ->where('bookings.created_at >=', $from . ' 00:00:00')
            ->where('bookings.created_at <=', $to . ' 23:59:59')
            ->orderBy('bookings.created_at', 'DESC')
            ->findAll();
    }
}
