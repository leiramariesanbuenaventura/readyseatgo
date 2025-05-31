<?php

namespace App\Models;

use CodeIgniter\Model;

class EmailVerificationModel extends Model
{
    protected $table = 'email_verifications';
    protected $primaryKey = 'id';

    // Fields allowed for insert/update
    protected $allowedFields = [
        'email',
        'code',
        'created_at',
        'expires_at',
        'verified'
    ];

    // Optional: Automatically manage created_at (updated_at is not in your table)
    public $useTimestamps = false; // You can leave this as false since you're managing timestamps manually
}