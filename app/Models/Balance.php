<?php

namespace App\Models;

use App\Enums\OperationStatus;
use App\Enums\OperationType;
use App\Observers\BalanceObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;

#[ObservedBy([BalanceObserver::class])]
class Balance extends Model
{
    use HasFactory;

    protected $table = 'balance';

    protected $fillable = [
        'process',
        'member_id',
        'amount',
        'project_id',
        'action',
        'created',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'created' => 'datetime',
            'process' => OperationType::class,
            'action' => OperationStatus::class,
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class, 'balance_id');
    }

    public function scopeDeposit(Builder $query): Builder
    {
        return $query->where('process', OperationType::DEPOSIT);
    }

    public function scopeWithdrawal(Builder $query): Builder
    {
        return $query->where('process', OperationType::WITHDRAWAL);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('action', OperationStatus::COMPLETED);
    }

    public function isDeposit(): bool
    {
        return $this->process === OperationType::DEPOSIT;
    }

    public function isWithdrawal(): bool
    {
        return $this->process === OperationType::WITHDRAWAL;
    }
}
