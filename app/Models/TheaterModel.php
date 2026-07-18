<?php

namespace App\Models;

use CodeIgniter\Model;

class TheaterModel extends Model
{
    protected $table         = 'theaters';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['name', 'total_seats'];
}
