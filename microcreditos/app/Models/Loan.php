<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Loan extends Model
{
    protected $fillable = ['client_id', 'principal', 'interest_rate', 'total_amount', 'balance', 'due_date', 'status', 'last_penalty_date'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Retorna o Saldo Base gravado no Banco de Dados (Sem mutação)
     */
    public function getSaldoBaseAttribute()
    {
        return $this->attributes['balance'];
    }

    /**
     * ATRIBUTO DINÂMICO: Exibe o Saldo Atualizado com Juros Simples de Mora (1% ao dia)
     */
    public function getBalanceAttribute($value)
    {
        if ($value <= 0) {
            return 0.00;
        }

        $hoje = Carbon::today();

        // Converte a data com segurança
        $dueDate = Carbon::parse($this->attributes['due_date'])->startOfDay();

        // Se estiver em atraso
        if ($hoje->greaterThan($dueDate)) {
            $diasEmAtraso = $dueDate->diffInDays($hoje);

            // JUROS SIMPLES: 1% ao dia sobre o saldo devedor base
            $taxaDiaria = 0.01;
            $multaAtraso = $value * ($taxaDiaria * $diasEmAtraso);

            return round($value + $multaAtraso, 2);
        }

        return round($value, 2);
    }
}
