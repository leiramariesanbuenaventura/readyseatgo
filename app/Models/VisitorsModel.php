<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitorsModel extends Model
{
    protected $table = 'visitor';
    protected $primaryKey = 'username'; // Primary key is username based on SQL dump
    protected $allowedFields = ['contact_person'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
}