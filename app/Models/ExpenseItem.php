<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseItem extends Model
{
    protected $fillable = [
        'expense_id',
        'name',
        'qty',
        'price',
        'subtotal',
    ];

    public function expense(): BelongsTo {
        return $this->belongsTo(related: ExpenseItem::class, foreignKey: 'expense_id');
    }
}
