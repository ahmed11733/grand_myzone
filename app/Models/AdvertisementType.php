<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdvertisementType extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'translation_id',
        'language',
    ];
    public function translation()
    {
        return $this->hasOne(AdvertisementType::class, 'translation_id');
    }
    public function translationChild()
    {
        return $this->belongsTo(AdvertisementType::class, 'translation_id');
    }
    public function translationParent()
    {
        return $this->hasOne(AdvertisementType::class, 'translation_id');
    }

}
