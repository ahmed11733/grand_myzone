<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Banner extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logAttributes = ['link_type', 'is_slider'];

    protected static $logName = 'banner';

    public function setImageAttribute($value)
    {
        if($value){
            $name = $value->store('banners', 'public');
            $this->attributes['image'] = $name;
        }
    }

    public function getImageAttribute($value)
    {
        if($value){
            return asset('storage/' . $value);
        }
    }

    public function translation()
    {
        return $this->hasOne(Banner::class, 'translation_id');
    }
}
