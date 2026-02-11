<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes, LogsActivity;

    protected $guarded = [];

    protected $casts = [
        'created_at' => 'datetime',
        'last_seen' => 'datetime',
        'verified_from' => 'datetime',
        'verified_to' => 'datetime',
        'requested_verified_from' => 'datetime',
        'requested_verified_to' => 'datetime',
    ];

    protected static $logAttributes = ['name', 'email', 'phone', 'password'];

    protected static $logName = 'user';

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
    ];

    public function setImageAttribute($value)
    {
        if($value){
            $name = $value->store('users', 'public');
            $this->attributes['image'] = $name;
        }
    }

    public function getImageAttribute($value)
    {
        if($value){
            return asset('storage/' . $value);
        }

        return asset('storage/users/default.jpg');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function hasPermission($permission)
    {
        return (bool) $this->permissions->where('slug', $permission)->count();
    }

    public function checkDeviceToken($device_token)
    {
        $this->device_token()->updateOrCreate([
            'device_token'  => $device_token,
        ]);
    }

    public function wishlist()
    {
        return $this->belongsToMany(Advertisement::class, 'wishlists');
    }

    public function device_token()
    {
        return $this->hasMany(PersonalDeviceToken::class);
    }

    public function last_device_token()
    {
        return $this->hasOne(PersonalDeviceToken::class)->latest();
    }

    // users that are followed by this user
    public function following()
    {
        return $this->belongsToMany(User::class, 'followings', 'follower_id', 'following_id');
    }

    // users that follow this user
    public function followers()
    {
        return $this->belongsToMany(User::class, 'followings', 'following_id', 'follower_id');
    }

    public function stories()
    {
        return $this->hasMany(Story::class)
            ->where('created_at', '>=' , Carbon::now()->subDay())
            ->where('admin_accepted', 1);
    }

    public function seen_stories()
    {
        return $this->belongsToMany(Story::class, 'seen_story')->withTimestamps();
    }

    public function advertisements()
    {
        return $this->hasMany(Advertisement::class);
    }

    public function report()
    {
        return $this->belongsToMany(ReportReason::class, 'reports', 'reporter_id', 'reason_id')
            ->withPivot('target_ads_id')
            ->withTimestamps();
    }

    public function messages()
    {
        return $this->belongsToMany(User::class, 'messages', 'sender_id', 'receiver_id');
    }

    public function special_advertisements()
    {
        return $this->belongsToMany(Advertisement::class, 'advertisement_special')
            ->withPivot('cost')
            ->withTimestamps();
    }

    public function notes()
    {
        return $this->hasMany(GeneralNote::class, 'type_id')->whereType('user');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function isCurrentlyVerified()
    {
        if (!$this->is_verified || !$this->verified_from || !$this->verified_to) {
            return false;
        }
        
        $now = now();
        return $this->verified_from->isPast() && $this->verified_to->isFuture();
    }
}
