<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class Government extends Model
{
    use SoftDeletes, LogsActivity;

    protected $guarded = [];

    protected static $logName = 'government';

    protected static $logAttributes = ['name'];

    public function translations()
    {
        return $this->hasMany(Government::class, 'translation_id');
    }

    public function translation()
    {
        return $this->hasOne(Government::class, 'translation_id');
    }

    public function cities()
    {
        return $this->hasMany(City::class);
    }
}
