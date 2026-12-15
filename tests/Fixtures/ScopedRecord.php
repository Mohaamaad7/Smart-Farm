<?php

declare(strict_types=1);

namespace Tests\Fixtures;

use App\Support\Tenancy\BelongsToFarm;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $farm_id
 * @property string $label
 */
final class ScopedRecord extends Model
{
    use BelongsToFarm;

    protected $table = 'scoped_records';

    protected $fillable = ['farm_id', 'label'];
}
