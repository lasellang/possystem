<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Transaction extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    
    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function items() {
        return $this->hasMany(TransactionItem::class);
    }
    
    public function user() {
        return $this->belongsTo(User::class);
    }
}
