<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerType extends Model
{
    use HasFactory;

    protected $table = 'customer_groups';
    
    protected $fillable = [
        'id',
        'name',
        'external_id',
    ];

    public $timestamps = false;
}