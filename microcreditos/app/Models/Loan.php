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

    public static function moneyToCents(string|int|float|null $amount): int
    {
        if ($amount === null) {
            return 0;
        }

        $amount = is_float($amount) ? number_format($amount, 2, '.', '') : (string) $amount;

        if (! preg_match('/^([+-]?)(\d+)(?:\.(\d*))?$/D', $amount, $matches)) {
            throw new \InvalidArgumentException('O valor monetário deve ser um decimal válido.');
        }

        $fraction = str_pad(substr($matches[3] ?? '', 0, 2), 2, '0');
        $cents = ((int) $matches[2] * 100) + (int) $fraction;

        if (isset($matches[3][2]) && $matches[3][2] >= '5') {
            $cents++;
        }

        return ($matches[1] ?? '') === '-' ? -$cents : $cents;
    }

    public static function centsToDecimal(int $cents): string
    {
        $negative = $cents < 0;
        $absoluteCents = abs($cents);

        return ($negative ? '-' : '')
            .intdiv($absoluteCents, 100)
            .'.'
            .str_pad((string) ($absoluteCents % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function centsToFloat(int $cents): float
    {
        return $cents / 100;
    }

    public static function formatCents(int $cents, string $decimalSeparator = '.', string $thousandsSeparator = ''): string
    {
        $negative = $cents < 0;
        $absoluteCents = abs($cents);

        return ($negative ? '-' : '')
            .number_format(intdiv($absoluteCents, 100), 0, '', $thousandsSeparator)
            .$decimalSeparator
            .str_pad((string) ($absoluteCents % 100), 2, '0', STR_PAD_LEFT);
    }

    public static function calculateTotalCents(int $principalCents, int $interestRateCents): int
    {
        $interestCents = intdiv(($principalCents * $interestRateCents) + 5000, 10000);

        return $principalCents + $interestCents;
    }

    /**
     * Retorna o Saldo Base gravado na Base de Dados (Sem mutação)
     */
    public function getSaldoBaseAttribute()
    {
        return self::centsToFloat(self::moneyToCents($this->attributes['balance']));
    }

    /**
     * ATRIBUTO DINÂMICO: Exibe o Saldo Atualizado com Multa de Juros Simples (1% ao dia)
     */
    public function getBalanceAttribute($value)
    {
        return self::centsToFloat($this->getCurrentBalanceCents());
    }

    public function getCurrentBalanceCents(): int
    {
        if (($this->attributes['status'] ?? null) === 'paid') {
            return 0;
        }

        $saldoBaseCents = self::moneyToCents($this->attributes['balance']);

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
            $diasEmAtraso = (int) $dueDate->diffInDays($hoje);
            $totalAmountCents = self::moneyToCents($this->attributes['total_amount']);
            $penaltyCents = intdiv(($totalAmountCents * $diasEmAtraso) + 50, 100);

            // A negative base balance accounts for payments already applied to overdue penalties.
            return max(0, $saldoBaseCents + $penaltyCents);
        }

        // Se estiver no prazo regular ou vencer hoje, devolve o saldo sem multa
        return max(0, $saldoBaseCents);
    }
}
