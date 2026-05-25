<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionGift extends Model
{
    protected $table = 'scodeweb_promotion_gifts';

    protected $fillable = [
        'level_id',
        'name',
        'product_id',
        'quantity',
        'price',
        'is_choice',
        'type'
    ];

    public $timestamps = false;

    public function level()
    {
        return $this->belongsTo(PromotionLevel::class, 'level_id');
    }
}
