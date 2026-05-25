<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionTotalLevel extends Model
{
    protected $table = 'scodeweb_promotion_total_levels';

    protected $fillable = [
        'promotion_id',
        'min_total',
        'max_total',
        'discount',
        'gift_mode',
    ];

    public $timestamps = false;

    public function promotion()
    {
        return $this->belongsTo(Promotion::class, 'promotion_id');
    }
}
