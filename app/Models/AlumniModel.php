<?php

namespace App\Models;

use CodeIgniter\Model;

class AlumniModel extends Model
{
    protected $table = 'alumni';
    protected $primaryKey = 'username'; // Primary key is username based on SQL dump
    protected $allowedFields = ['college_department'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
}