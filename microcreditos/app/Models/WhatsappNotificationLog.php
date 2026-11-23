<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsappNotificationLog extends Model
{
    protected $fillable = [
        'user_id',
        'client_id',
        'loan_id',
        'phone',
        'message',
        'status',
        'provider_response',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
