<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminProfile extends Model
{
    use HasFactory;

    protected $table = 'admin_profiles';
    
    protected $fillable = [
        'user_id',
        'email',
        'first_name',
        'last_name',
        'phone',
        'company',
        'gender',
        'group_id',
        'group_name',
        'warehouse_id',
        'warehouse_ids',
        'manager_id',
        'customer_groups_ids',
        'dieuphoi_truong',
    ];

    public $timestamps = false;
    protected $primaryKey = 'user_id';
    public $incrementing = false;

    // Relationship: Admin Profile belongs to User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Relationship: Admin Profile belongs to Warehouse
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'external_id');
    }

    // Relationship: Admin Profile belongs to Role
    public function role()
    {
        return $this->belongsTo(Role::class, 'group_id', 'id');
    }

    // Relationship: Manager
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id', 'id');
    }
}