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
     * ATRIBUTO DINÂMICO: Exibe o Saldo Atualizado com Multa Acumulativa (1% ao dia) sobre Total + Juros
     */
    public function getBalanceAttribute($value)
    {
        if ($value <= 0) {
            return 0.00;
        }

        $hoje = Carbon::today();

        // 1. Forçar a leitura da data no formato correto (Ano-Mês-Dia ou Dia/Mês/Ano)
        $rawDueDate = $this->attributes['due_date'];

        if (str_contains($rawDueDate, '/')) {
            $dueDate = Carbon::createFromFormat('d/m/Y', $rawDueDate)->startOfDay();
        } else {
            $dueDate = Carbon::parse($rawDueDate)->startOfDay();
        }

        // 2. A multa SÓ é aplicada se HOJE for estritamente maior que a Data Limite
        if ($hoje->greaterThan($dueDate)) {
            $diasEmAtraso = $dueDate->diffInDays($hoje);

            $totalAmount = $this->attributes['total_amount'];

            // Descobre quanto o cliente já pagou (Total Projetado Inicial - Saldo Base Gravado)
            $valorPago = $totalAmount - $value;

            // Aplica 1% por dia acumulado sobre o Total Projetado (Capital + Juros)
            $totalComMulta = $totalAmount * pow(1.01, $diasEmAtraso);

            // O novo saldo será o Total com Multa subtraído dos pagamentos já feitos
            $novoSaldo = $totalComMulta - $valorPago;

            return round(max(0, $novoSaldo), 2);
        }

        // Se estiver no prazo regular (antes ou no dia do vencimento), devolve o valor sem multa
        return round($value, 2);
    }
}
