<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Purchase extends Model
{
   use HasFactory,HasUuids,SoftDeletes;

    protected $table = 'purchases';
    protected $keyType = "string";
    public $incrementing = false;

    protected $fillable = [
       'total_amount',
       'status',
       'supplier_id',
       'user_id',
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

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id')->withTrashed();

    }

     public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function purchaseItem()
    {
        return $this->hasMany(PurchaseItem::class, 'purchase_id', 'id');
    }
}
