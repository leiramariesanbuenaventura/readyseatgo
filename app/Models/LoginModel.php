<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginModel extends Model
{
    protected $table = 'login';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'email', 'password', 'attendee_type', 'first_name', 'surname', 'birthdate', 'gender'];
    protected $returnType = 'array';
    protected $useTimestamps = false; // Based on your SQL dump, no created_at/updated_at
}