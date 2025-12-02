<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finance extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $casts = ['transaction_date' => 'date'];
    
    public function account() {
        return $this->belongsTo(Account::class);
    }
}
