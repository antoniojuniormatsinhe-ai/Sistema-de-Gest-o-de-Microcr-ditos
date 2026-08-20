<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = ['client_id','principal','total_amount','balance','due_date','status', 'last_penalty_date'];

    public function client(){
        return $this->belongsTo(Client::class);
    }
    public function transactions(){
        return $this->hasMany(Transaction::class);
    }
}
