<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingSeatModel extends Model
{
    protected $table         = 'booking_seats';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['booking_id', 'schedule_id', 'seat_number'];
}
