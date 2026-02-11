<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class City extends Model
{
    use SoftDeletes, LogsActivity;

    protected $guarded = [];

    protected static $logName = 'city';

    protected static $logAttributes = ['name'];

    public function translations()
    {
        return $this->hasMany(City::class, 'translation_id');
    }

    public function translation()
    {
        return $this->hasOne(City::class, 'translation_id');
    }

    public function areas()
    {
        return $this->hasMany(Area::class);
    }
}
