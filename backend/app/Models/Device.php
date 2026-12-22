<?php

namespace App\Models;

use App\Enums\DeviceStatus;
use App\Enums\DeviceType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'type', 'location', 'status', 'purchased_at', 'notes'];

    protected function casts(): array
    {
        return [
            'type' => DeviceType::class,
            'status' => DeviceStatus::class,
            'purchased_at' => 'date',
        ];
    }

    public function repairs(): HasMany
    {
        return $this->hasMany(Repair::class);
    }

    /** @param array{q?: ?string, type?: ?string, status?: ?string} $filters */
    public function scopeFilter(Builder $query, array $filters): void
    {
        $query
            ->when($filters['q'] ?? null, function (Builder $query, string $q) {
                // % dan _ punya arti khusus di LIKE, jadi dinetralkan dulu.
                $term = '%'.addcslashes($q, '%_\\').'%';

                // Dibungkus where() supaya OR tidak "bocor" ke filter lain.
                $query->where(fn (Builder $w) => $w
                    ->whereLike('code', $term)
                    ->orWhereLike('name', $term)
                    ->orWhereLike('location', $term));
            })
            ->when($filters['type'] ?? null, fn (Builder $query, string $type) => $query->where('type', $type))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status));
    }
}
