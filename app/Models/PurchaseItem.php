<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseItem extends Model
{
      use HasFactory,HasUuids,SoftDeletes;

    protected $table = 'purchase_items';
    protected $keyType = "string";
    public $incrementing = false;

    protected $fillable = [
       'quantity',
       'unit_price',
       'subtotal',
       'purchase_id',
       'product_id',
    ];
    
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts()
    {
        return [
            'created_at'  => 'datetime',
            'updated_at'  => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }


     public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id')->withTrashed();
;
    }

    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id', 'id');
    }
}
