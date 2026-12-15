<?php

declare(strict_types=1);

namespace App\Support\Tenancy;

use App\Models\Farm;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Marks a model as farm-owned (tenant data).
 *
 *  - Adds FarmScope to every query.
 *  - Fills farm_id from FarmContext on create; refuses to create without a farm.
 *  - Prevents moving a record to another farm.
 *
 * @mixin Model
 */
trait BelongsToFarm
{
    public static function bootBelongsToFarm(): void
    {
        static::addGlobalScope(new FarmScope);

        static::creating(function (Model $model): void {
            $context = app(FarmContext::class);

            if (blank($model->getAttribute('farm_id'))) {
                if (! $context->has()) {
                    throw MissingFarmContextException::forModel($model);
                }

                $model->setAttribute('farm_id', $context->id());

                return;
            }

            // An explicit farm_id must match the active farm (unless platform bypass).
            if ($context->has() && ! $context->isBypassed()
                && (int) $model->getAttribute('farm_id') !== $context->id()) {
                throw new \LogicException(sprintf(
                    'Creating [%s] for a farm other than the active one is not allowed.',
                    $model::class,
                ));
            }
        });

        static::updating(function (Model $model): void {
            if ($model->isDirty('farm_id')) {
                throw new \LogicException(sprintf('Changing farm_id of [%s] is not allowed.', $model::class));
            }
        });
    }

    /**
     * @return BelongsTo<Farm, $this>
     */
    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }
}
