<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VoucherRedeem extends Model
{
    use HasFactory;

    protected $table = 'voucher_redeem';

    protected $fillable = [
        'voucher_id',
        'member_id',
        'redeem',
        'projects',
    ];

    protected function casts(): array
    {
        return [
            'redeem' => 'boolean',
        ];
    }

    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function getProjectsArray(): array
    {
        if (empty($this->projects)) {
            return [];
        }

        return array_map('intval', explode(',', $this->projects));
    }

    public function hasProject(int $projectId): bool
    {
        return in_array($projectId, $this->getProjectsArray());
    }
}
