<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\FarmFactory;
use Filament\Models\Contracts\HasName;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * The tenant (ADR-0002). Farm-level settings (timezone, currency, locale) live here,
 * never in code.
 *
 * @property int $id
 * @property string $uuid
 * @property int $account_id
 * @property string $name
 * @property string $slug
 * @property string $country_code
 * @property string $timezone
 * @property string $currency
 * @property string $locale
 * @property string|null $location
 * @property array<string, mixed>|null $settings
 */
class Farm extends Model implements HasName
{
    /** @use HasFactory<FarmFactory> */
    use HasFactory;

    use HasUuids;
    use SoftDeletes;

    protected $fillable = [
        'account_id', 'name', 'slug', 'country_code', 'timezone', 'currency', 'locale', 'location', 'settings',
    ];

    /** Mirrors DB defaults so freshly created models are complete (strict mode). */
    protected $attributes = [
        'country_code' => 'EG',
        'timezone' => 'Africa/Cairo',
        'currency' => 'EGP',
        'locale' => 'ar',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Farm $farm): void {
            if (blank($farm->slug)) {
                $farm->slug = Str::lower(Str::random(10));
            }
        });
    }

    /**
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getFilamentName(): string
    {
        return $this->name;
    }

    /**
     * @return BelongsTo<Account, $this>
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('is_owner')->withTimestamps();
    }
}
