<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'booking_id', 'method', 'proof_file', 'status', 'paid_at',
        'snap_token', 'transaction_id', 'payment_url', 'payment_type',
        'gross_amount', 'transaction_status', 'settlement_time',
    ];

    public function getAllDetailed(): array
    {
        return $this->select(
                'payments.*, bookings.booking_code, bookings.total_amount, users.name AS customer_name, '
                . 'movies.title'
            )
            ->join('bookings', 'bookings.id = payments.booking_id')
            ->join('users', 'users.id = bookings.user_id')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->orderBy('payments.created_at', 'DESC')
            ->findAll();
    }

    public function getByBooking(int $bookingId): ?array
    {
        return $this->where('booking_id', $bookingId)->first();
    }
}
