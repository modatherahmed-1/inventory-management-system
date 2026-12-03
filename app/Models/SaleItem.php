<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SaleItem extends Model
{
     use HasFactory,HasUuids,SoftDeletes;

    protected $table = 'sale_items';
    protected $keyType = "string";
    public $incrementing = false;

    protected $fillable = [
       'quantity',
       'unit_price',
       'subtotal',
       'sale_id',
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

    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id', 'id');
    }

     public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id')->withTrashed();
;
    }

}
