<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Client extends Model
{
    use HasFactory;

    // VERIFICA SE O 'user_id' ESTÁ AQUI NESTA LISTA!
    protected $fillable = [
        'name',
        'bi_number',
        'cell_number',
        'cell_number2',
        'residence',
        'guarantee',
        'bi_document',
        'user_id',
        'whatsapp_reminder_consent',
        'whatsapp_reminder_consent_at',
    ];

    protected function casts(): array
    {
        return [
            'whatsapp_reminder_consent' => 'boolean',
            'whatsapp_reminder_consent_at' => 'datetime',
        ];
    }

    // O Filtro Global Automático
    protected static function booted()
    {
        static::addGlobalScope('user', function (Builder $builder) {
            if (Auth::check()) {
                $builder->where('user_id', Auth::id());
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
