<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penalty extends Model
{
    protected $fillable = ['borrow_transaction_id', 'type', 'amount', 'reason', 'is_paid', 'paid_at'];

    protected $casts = ['amount' => 'decimal:2', 'is_paid' => 'boolean', 'paid_at' => 'datetime'];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(BorrowTransaction::class, 'borrow_transaction_id');
    }
}
