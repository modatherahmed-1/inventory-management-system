<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory,HasUuids,SoftDeletes;

    protected $table = 'suppliers';
    protected $keyType = "string";
    public $incrementing = false;

    protected $fillable = [
       'name',
       'email',
       'phone',
       'address',
    ];
    
    protected function casts()
    {
        return [
            'created_at'  => 'datetime',
            'updated_at'  => 'datetime',
            'deleted_at' => 'datetime',
        ]; 
    }

    public function purchase()
    {
        return $this->hasMany(Purchase::class, 'supplier_id', 'id');
    }
    
}
