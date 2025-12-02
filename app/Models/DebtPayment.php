<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DebtPayment extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    protected $casts = ['payment_date' => 'date'];
    
    public function debt() {
        return $this->belongsTo(Debt::class);
    }
    
    public function account() {
        return $this->belongsTo(Account::class);
    }
}
