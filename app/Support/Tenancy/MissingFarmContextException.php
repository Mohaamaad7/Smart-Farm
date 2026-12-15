<?php

declare(strict_types=1);

namespace App\Support\Tenancy;

use Illuminate\Database\Eloquent\Model;
use RuntimeException;

final class MissingFarmContextException extends RuntimeException
{
    public static function forModel(Model $model): self
    {
        return new self(sprintf(
            'Cannot create [%s] without a farm in context. Set FarmContext (or pass farm_id explicitly).',
            $model::class,
        ));
    }
}
