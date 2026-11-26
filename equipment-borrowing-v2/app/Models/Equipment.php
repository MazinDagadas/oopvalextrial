<?php

namespace App\Models;

use App\Enums\EquipmentCondition;
use App\Enums\EquipmentStatus;
use App\Exceptions\BorrowingException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * ENCAPSULATION: quantity_available is not mass-assignable. It can only change
 * through decreaseStock(), increaseStock(), register() and updateDetails(),
 * which reject any change that would break the stock invariants.
 */
class Equipment extends Model
{
    protected $table = 'equipment';

    protected $fillable = [
        'equipment_category_id', 'name', 'asset_tag', 'description',
        'status', 'condition', 'quantity_total', 'replacement_value',
    ];

    protected $casts = [
        'status' => EquipmentStatus::class,
        'condition' => EquipmentCondition::class,
        'quantity_total' => 'integer',
        'quantity_available' => 'integer',
        'replacement_value' => 'decimal:2',
    ];

    public static function register(array $data): self
    {
        $equipment = new self($data + [
            'status' => EquipmentStatus::Available->value,
            'condition' => EquipmentCondition::Good->value,
        ]);
        $equipment->quantity_available = (int) $equipment->quantity_total;
        $equipment->save();

        return $equipment;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(EquipmentCategory::class, 'equipment_category_id');
    }

    public function borrowItems(): HasMany
    {
        return $this->hasMany(BorrowItem::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $term
            ? $query->where(fn ($q) => $q->where('name', 'like', "%{$term}%")->orWhere('asset_tag', 'like', "%{$term}%"))
            : $query;
    }

    public function scopeBorrowable(Builder $query): Builder
    {
        return $query->where('status', EquipmentStatus::Available->value)
            ->where('condition', '!=', EquipmentCondition::Damaged->value)
            ->where('quantity_available', '>', 0);
    }

    public function isBorrowable(): bool
    {
        return $this->status === EquipmentStatus::Available
            && $this->condition !== EquipmentCondition::Damaged;
    }

    public function canLend(int $quantity): bool
    {
        return $this->isBorrowable() && $quantity > 0 && $this->quantity_available >= $quantity;
    }

    public function decreaseStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new BorrowingException('Quantity must be at least 1.');
        }
        if (! $this->canLend($quantity)) {
            throw new BorrowingException("{$this->name} cannot be lent out (unavailable, damaged, under maintenance, or not enough stock).");
        }

        $this->quantity_available -= $quantity;
        $this->save();
    }

    public function increaseStock(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new BorrowingException('Quantity must be at least 1.');
        }
        if ($this->quantity_available + $quantity > $this->quantity_total) {
            throw new BorrowingException("Returning {$quantity} unit(s) of {$this->name} would exceed its total stock.");
        }

        $this->quantity_available += $quantity;
        $this->save();
    }

    /** Remove damaged units from circulation (they were never restocked). */
    public function writeOffUnits(int $quantity): void
    {
        if ($quantity <= 0 || $this->quantity_total - $quantity < $this->quantity_available) {
            throw new BorrowingException('Invalid number of units to write off.');
        }

        $this->quantity_total -= $quantity;
        $this->save();
    }

    public function updateDetails(array $data): void
    {
        $borrowedOut = $this->quantity_total - $this->quantity_available;
        $newTotal = (int) ($data['quantity_total'] ?? $this->quantity_total);

        if ($newTotal < $borrowedOut) {
            throw new BorrowingException("Total quantity cannot be lower than the {$borrowedOut} unit(s) currently borrowed.");
        }

        $this->fill($data);
        $this->quantity_available = $newTotal - $borrowedOut;
        $this->save();
    }
}
