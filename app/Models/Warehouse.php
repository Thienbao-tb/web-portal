<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $table = 'warehouse';
    
    protected $fillable = [
        'id',
        'code',
        'name',
        'external_id',
    ];

    public $timestamps = false;

    // Relationship: Warehouse has many users
    public function users()
    {
        return $this->hasMany(User::class, 'warehouse_id', 'external_id');
    }

    // Relationship: Warehouse has many admin profiles
    public function adminProfiles()
    {
        return $this->hasMany(AdminProfile::class, 'warehouse_id', 'external_id');
    }
}