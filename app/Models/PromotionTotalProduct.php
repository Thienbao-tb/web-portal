<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromotionTotalProduct extends Model
{
    protected $table = 'scodeweb_promotion_total_products';

    protected $fillable = [
        'promotion_id',
        'product_name',
        'product_id',
    ];

    public $timestamps = false;

    public function promotion()
    {
        return $this->belongsTo(Promotion::class, 'promotion_id');
    }
}
