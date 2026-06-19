<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'client_id',
        'freelancer_id',
        'budget',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'client_id');
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'freelancer_id');
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class, 'project_id');
    }

    public function balanceOperations(): HasMany
    {
        return $this->hasMany(Balance::class, 'project_id');
    }
}
