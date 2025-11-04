<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Shop;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'shop_id', // যদি accepted shop এর সাথে সংযুক্ত থাকে
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * user কোন shop এর সাথে connect আছে
     */
    public function shop()
    {
        return $this->belongsTo(Shop::class, 'shop_id');
    }

    /**
     * company_user টেবিলের মাধ্যমে join request সম্পর্ক
     */
    public function shopRequests()
    {
        return $this->belongsToMany(Shop::class, 'company_user')
                    ->withPivot('status')
                    ->withTimestamps();
    }
}
