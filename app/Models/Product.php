<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory,HasUuids,SoftDeletes;

    protected $table = 'products';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'name',
        'sku',
        'description',
        'image',
        'purchase_price',
        'selling_price',
        'current_stock',
        'minimum_stock',
        'category_id',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts()
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function purchase_item()
    {
        return $this->hasMany(PurchaseItem::class, 'product_id', 'id');
    }

    public function sale_item()
    {
        return $this->hasMany(SaleItem::class, 'product_id', 'id');
    }

    public function stock_movement()
    {
        return $this->hasMany(StockMovement::class, 'product_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
