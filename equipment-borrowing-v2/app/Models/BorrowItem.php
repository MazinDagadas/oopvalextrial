<?php

namespace App\Models;

use App\Enums\EquipmentCondition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BorrowItem extends Model
{
    protected $fillable = ['borrow_transaction_id', 'equipment_id', 'quantity', 'return_condition'];

    protected $casts = ['return_condition' => EquipmentCondition::class];

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(BorrowTransaction::class, 'borrow_transaction_id');
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
