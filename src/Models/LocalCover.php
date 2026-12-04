<?php

namespace App\Models;

use PXP\Data\Model;

/**
 * @property-read int $id
 * @property-read string $file
 * @property-read string $uuid
 */
class LocalCover extends Model
{
    protected $table = 'local_covers';
}
