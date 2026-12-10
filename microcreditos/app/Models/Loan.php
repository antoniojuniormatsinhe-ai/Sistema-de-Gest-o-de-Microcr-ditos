<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Loan extends Model
{
    protected $fillable = [
        'client_id',
        'principal',
        'interest_rate',
        'total_amount',
        'balance',
        'due_date',
        'status',
        'last_penalty_date'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Retorna o Saldo Base gravado na Base de Dados (Sem mutação)
     */
    public function getSaldoBaseAttribute()
    {
        return (float) $this->attributes['balance'];
    }

    /**
     * ATRIBUTO DINÂMICO: Exibe o Saldo Atualizado com Multa de Juros Simples (1% ao dia)
     */
    public function getBalanceAttribute($value)
    {
        if (($this->attributes['status'] ?? null) === 'paid') {
            return 0.00;
        }

        $saldoBase = (float) $value;

        $hoje = Carbon::today();
        $rawDueDate = $this->attributes['due_date'];

        // 1. Normaliza a data de vencimento
        if (str_contains($rawDueDate, '/')) {
            $dueDate = Carbon::createFromFormat('d/m/Y', $rawDueDate)->startOfDay();
        } else {
            $dueDate = Carbon::parse($rawDueDate)->startOfDay();
        }

        // 2. A multa SÓ é aplicada no dia SEGUINTE ao vencimento
        if ($hoje->greaterThan($dueDate)) {
            $diasEmAtraso = $dueDate->diffInDays($hoje);
            $totalAmount = (float) $this->attributes['total_amount'];

            // A negative base balance accounts for payments already applied to overdue penalties.
            // Descobre quanto o cliente já pagou (Total Contratado - Saldo Base Atual)
            $valorPago = $totalAmount - $saldoBase;

            // JUROS SIMPLES: 1% diário fixo multiplicando pelos dias
            $multaSimples = $totalAmount * (0.01 * $diasEmAtraso);
            $totalComMulta = $totalAmount + $multaSimples;

            // Subtrai os pagamentos efetuados
            $novoSaldo = $totalComMulta - $valorPago;

            return round(max(0, $novoSaldo), 2);
        }

        // Se estiver no prazo regular ou vencer hoje, devolve o saldo sem multa
        return round(max(0, $saldoBase), 2);
    }
}
