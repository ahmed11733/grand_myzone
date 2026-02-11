<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Setting extends Model
{
    use LogsActivity;
    const ADVERTISEMENT_MODIFY_TIME = 'advertisement_modify_time';

    protected $guarded = [];

    protected $appends = ['translation'];

    protected static $logName = 'setting';

    protected static $logAttributes = ['key', 'value'];

    public function setImageAttribute($value)
    {
        if($value){
            $name = $value->store('settings', 'public');
            $this->attributes['image'] = $name;
        }
    }

    public function getImageAttribute($value)
    {
        if($value){
            return asset('storage/' . $value);
        }
    }

    public function translations()
    {
        return $this->hasMany(Setting::class, 'translation_id');
    }

    public function translation()
    {
        return $this->hasOne(Setting::class, 'translation_id');
    }
}
