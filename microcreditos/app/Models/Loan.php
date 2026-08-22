<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Loan extends Model
{
    protected $fillable = ['client_id','principal','total_amount','balance','due_date','status', 'last_penalty_date'];

    public function client(){
        return $this->belongsTo(Client::class);
    }
    
    public function transactions(){
        return $this->hasMany(Transaction::class);
    }

    /**
     * ATRIBUTO DINÂMICO: Calcula o saldo atualizado com juros de mora em tempo real (1% ao dia).
     */
    public function getBalanceAttribute($value)
    {
        // Se o saldo base for zero ou negativo, retorna 0
        if ($value <= 0) {
            return 0;
        }

        $hoje = Carbon::today();
        $dueDate = Carbon::parse($this->due_date);

        // Se já passou da data limite, calcula os dias de atraso
        if ($hoje->greaterThan($dueDate)) {
            $diasEmAtraso = $dueDate->diffInDays($hoje);
            
            // Taxa de 1% ao dia aplicada sobre o saldo guardado
            $taxaDiaria = 0.01;
            $jurosAcumulados = $value * ($taxaDiaria * $diasEmAtraso);

            return round($value + $jurosAcumulados, 2);
        }

        return $value;
    }
}