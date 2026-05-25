<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';
    
    protected $fillable = [
        'id',
        'customer_code',
        'name',
        'customer_type_id',
        'city_id',
        'address',
        'phone',
        'email',
        'email_reset',
        'parent_id',
        'created_at',
        'updated_at',
        'contact',
        'tax_number',
        'status',  
        'bank_account',
        'name_buy_vat',
        'warehouse_id',
        'note',
        'company',
        'address_new',
        'group_name'
    ];

    public $timestamps = true;

    // Relationship: Role has many users through pivot
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_role', 'role_id', 'user_id');
    }
}