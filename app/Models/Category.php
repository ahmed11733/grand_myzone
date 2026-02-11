<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class Category extends Model
{
    use SoftDeletes, LogsActivity;

    protected static $logName = 'category';

    protected static $logAttributes = ['name', 'active'];

    protected $guarded = [];
//    protected $appends = ['translation'];

    public function setImageAttribute($value)
    {
        if($value){
            $name = $value->store('categories', 'public');
            $this->attributes['image'] = $name;
        }
    }

    public function getImageAttribute($value)
    {
        if($value){
            return asset('storage/' . $value);
        }
    }

    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    public function scopeMainCategory($query)
    {
        return $query->whereNull(['parent_id', 'translation_id'])->active();
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function subcategory()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function translations()
    {
        return $this->hasMany(Category::class, 'translation_id');
    }

    public function translation()
    {
        return $this->hasOne(Category::class, 'translation_id');
    }

    public function attributes()
    {
        return $this->hasMany(AttributeCategory::class);
    }

    public function tags()
    {
        return $this->hasMany(AdvertisementType::class);
    }

    public static function values($category_id)
    {
        $parentAttributes = Category::find($category_id)->attributes()->pluck('id');

        $childAttributes = AttributeCategory::whereIn('parent_id', $parentAttributes)->where('used_tag', 1)->get();

        return $childAttributes;
    }
    public function properties()
    {
        return $this->belongsToMany(Property::class, 'category_property', 'category_id')
            ->withTimestamps();
    }


}
