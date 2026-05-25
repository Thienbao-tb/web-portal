<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $guarded = [];

    public $timestamps = false;

    protected $casts = [
        'old_data' => 'array',
        'new_data' => 'array'
    ];
}
