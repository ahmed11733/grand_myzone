<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class Area extends Model
{
    use SoftDeletes, LogsActivity;

    protected $guarded = [];

    protected static $logName = 'area';

    protected static $logAttributes = ['name'];

    public function translations()
    {
        return $this->hasMany(Area::class, 'translation_id');
    }

    public function translation()
    {
        return $this->hasOne(Area::class, 'translation_id');
    }
}
