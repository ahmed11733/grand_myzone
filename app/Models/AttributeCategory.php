<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class AttributeCategory extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logName = 'attribute_category';

    protected static $logAttributes = ['key', 'value', 'value_text', 'value_type'];

    public function values()
    {
        return $this->hasMany(AttributeCategory::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(AttributeCategory::class, 'parent_id');
    }

    public function advertisements()
    {
        return $this->belongsToMany(Advertisement::class, 'advertisement_attributes');
    }

    public function translation()
    {
        return $this->hasOne(AttributeCategory::class, 'translation_id');
    }
}
