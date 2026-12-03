<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
      use HasFactory,HasUuids,SoftDeletes;

    protected $table = 'sales';
    protected $keyType = "string";
    public $incrementing = false;

    protected $fillable = [
       'total_amount',
       'status',
       'user_id',
       'customer_id',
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

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id')->withTrashed();

    }

     public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function saleItem()
    {
        return $this->hasMany(SaleItem::class, 'sale_id', 'id');
    }
}
