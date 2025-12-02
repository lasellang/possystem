<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Account extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    
    public function finances() {
        return $this->hasMany(Finance::class);
    }
}
