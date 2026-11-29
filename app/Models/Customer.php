<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
      use HasFactory,HasUuids,SoftDeletes;

    protected $table = 'customers';
    protected $keyType = "string";
    public $incrementing = false;

    protected $fillable = [
       'name',
       'email',
       'address',
       'phone',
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
        return $this->hasMany(Sale::class, 'customer_id', 'id');
    }
    
}
