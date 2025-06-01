<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginModel extends Model
{
    protected $table = 'login';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'email', 'password', 'attendee_type', 'first_name', 'surname', 'birthdate', 'gender', 'profile_image'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
}