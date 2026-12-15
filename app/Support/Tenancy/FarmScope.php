<?php

declare(strict_types=1);

namespace App\Support\Tenancy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Restricts every query on a farm-owned model to the current farm.
 * With no farm in context (and no explicit bypass) it matches nothing.
 *
 * @template TModel of Model
 *
 * @implements Scope<TModel>
 */
final class FarmScope implements Scope
{
    /**
     * @param  Builder<covariant TModel>  $builder
     * @param  TModel  $model
     */
    public function apply(Builder $builder, Model $model): void
    {
        $context = app(FarmContext::class);

        if ($context->isBypassed()) {
            return;
        }

        $farmId = $context->id();

        if ($farmId === null) {
            $builder->whereRaw('1 = 0');

            return;
        }

        $builder->where($model->qualifyColumn('farm_id'), $farmId);
    }
}
