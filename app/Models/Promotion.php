<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $table = 'scodeweb_promotions';

    protected $fillable = [
        'name',
        'promotion_code',
        'start_date',
        'end_date',
        'customer_ids',
        'mode',
        'status',
        'is_stackable',
        'promotion_type',
        'attachment',
        'created',
        'created_by',
        'deleted',
        'note',
        'warehouse_id'
    ];

    public $timestamps = false;

    // Quan hệ
    public function levels()
    {
        return $this->hasMany(PromotionLevel::class, 'promotion_id');
    }

    public function gifts()
    {
        return $this->hasMany(PromotionGift::class, 'promotion_id');
    }

    public function products()
    {
        return $this->hasMany(PromotionProduct::class, 'promotion_id');
    }

    public function totalProducts()
    {
        return $this->hasMany(PromotionTotalProduct::class, 'promotion_id');
    }

    public function totalLevels()
    {
        return $this->hasMany(PromotionTotalLevel::class, 'promotion_id');
    }
}
