<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Support\Facades\DB;

class Advertisement extends Model
{
    use SoftDeletes, LogsActivity;

    protected $guarded = [];

    protected $dates = ['created_at', 'ended_at'];

    protected $fillable=[
        'user_id',
        'category_id',
        'type_id',
        'title',
        'price',
        'negotiable',
        'government_id',
        'city_id',
        'area',
        'address',
        'latitude',
        'longitude',
        'visible',
        'special',
        'purchased',
        'view_count',
        'description',
        'ended_at',
        'reject_reason',
    ];


    protected static $logAttributes =
        [
            'title', 'price', 'negotiable', 'visible', 'special', 'purchased', 'description',
        ];

    protected static $logName = 'advertisement';
//    public function getEndedAtAttribute($value){
//        if($value) {
//            dd($this->);
//
//            return $this->attributes('ended_at');
//        }
//        else{
//            return null;
//        }
//    }
//
    public function scopeVisible($query)
    {

//            return $query->selectRaw('CASE WHEN Special = 1 THEN ended_at >'. now()->format('Y-m-d'))->where(['visible' => 1, 'purchased' => 0]);
            //return $query->whereRaw('IF(special = "1", ended_at) = ?', [now()->format('Y-m-d')])
        //ModelName::whereRaw('IF (`type` = 1, `number` > 1,`date` = today())')->get();
            return $query->whereRaw('IF(`special`= 1 , `ended_at` > ? , `ended_at` IS NULL)',[now()->format('Y-m-d')])
//                ->orWhereRaw('IF(`special`= 0 ,`ended_at` = NULL, `ended_at` > '.now()->format('Y-m-d').')')
                        ->where(['visible' => 1, 'purchased' => 0]);




//        ->where(['visible' => 1, 'purchased' => 0]);
//                ->whereDate('ended_at', '>', now()->format('Y-m-d'));

    }

    public function attributes($type = null, $used_tag = null)
    {
        return $this->belongsToMany(AttributeCategory::class, 'advertisement_attributes')
            ->withPivot('text', 'attribute_type')
            ->when(!empty($type) && is_numeric($used_tag) , function ($query) use ($type, $used_tag){
                $query->where(['advertisement_attributes.attribute_type' => $type,
                    'advertisement_attributes.used_tag' => $used_tag]);
            });
    }
    public function notifications(){
        return $this->hasMany(Notification::class,'advertisement_id','id');
    }

   public function getValueKeyText()
    {
        return $this->belongsToMany(AttributeCategory::class, 'advertisement_attributes')
            ->withPivot('text')
            ->where(function($query) {
                $query->where('advertisement_attributes.attribute_type', 'value')
                ->orWhere('advertisement_attributes.text', '!=', null);
            });
    }

    public function key()
    {
        return $this->attributes('key', 0);
    }

    public static function parent($id)
    {
        return AttributeCategory::find($id)->parent;
    }

    public function allValues()
    {
        return
        $this->belongsToMany(AttributeCategory::class, 'advertisement_attributes')
        ->where('advertisement_attributes.attribute_type','value');
    }

    public function value()
    {
        return $this->attributes('value', 0);
    }

    public function used_tag_key()
    {
        return $this->attributes('key', 1);
    }

    public function used_tag_value()
    {
        return $this->attributes('value', 1);
    }

    public function getFirstUsedTagKey()
    {
        return $this->belongsToMany(AttributeCategory::class, 'advertisement_attributes')
            ->where(['advertisement_attributes.attribute_type' => 'key',
                'advertisement_attributes.used_tag' => 1]);
    }

    public function getFirstUsedTagKValue()
    {
        return $this->belongsToMany(AttributeCategory::class, 'advertisement_attributes')
            ->where(['advertisement_attributes.attribute_type' => 'value',
                'advertisement_attributes.used_tag' => 1])
            ->first();
    }

    public function images()
    {
        return $this->hasMany(AdvertisementImage::class);
    }

    public function wishlist()
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }

    public function government()
    {
        return $this->belongsTo(Government::class)->withTrashed();
    }

    public function city()
    {
        return $this->belongsTo(City::class)->withTrashed();
    }

    public function areaRelation()
    {
        return $this->belongsTo(Area::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function specialAdvertisement()
    {
        return $this->belongsToMany(User::class, 'advertisement_special');
    }

    public function getPriceAttribute($value)
    {
        return number_format((float)$value, 2, '.', '');
    }

    public function notes()
    {
        return $this->hasMany(GeneralNote::class, 'type_id')
            ->whereType('advertisement');
    }
    public function properties($used_tag = null)
    {
        return $this->belongsToMany(Property::class)
            ->withPivot('text')
            ->withTimestamps()
            ->when(is_numeric($used_tag), function ($query) use ($used_tag) {
                $query->where('is_category_type', $used_tag);
            });

    }
    public function banner(){
        return $this->hasOne(Banner::class,'link_id','id')->where('link_type','advertisement');
    }
    public function tag(){
        return $this->belongsTo(AdvertisementType::class,'type_id','id');
    }
    public function getAreaAttribute($value){
        if($value== null) {
            return '-';
        }
        else{
            return $value;
        }
    }

    public function scopeOrderByVerifiedUsers($query)
    {
        return $query->leftJoin('users', 'advertisements.user_id', '=', 'users.id')
            ->select('advertisements.*')
            ->orderByRaw('
                CASE 
                    WHEN users.is_verified = 1 
                         AND users.verified_from <= NOW() 
                         AND users.verified_to > NOW() 
                         AND users.verified_views_remaining > 0 
                    THEN 0 
                    ELSE 1 
                END ASC
            ')
            ->orderByRaw('
                CASE 
                    WHEN users.is_verified = 1 
                         AND users.verified_from <= NOW() 
                         AND users.verified_to > NOW() 
                         AND users.verified_views_remaining > 0 
                    THEN users.verified_views_remaining 
                    ELSE 0 
                END DESC
            ');
    }

}
