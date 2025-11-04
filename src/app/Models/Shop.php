<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Shop extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'db_host',
        'db_port',
        'db_name',
        'db_username',
        'db_password',
    ];

    /**
     * এক কোম্পানির অনেক user থাকতে পারে
     */
    public function users()
    {
        return $this->hasMany(User::class, 'shop_id');
    }

    /**
     * join request সম্পর্ক — company_user টেবিলের মাধ্যমে
     */
    public function requests()
    {
        return $this->belongsToMany(User::class, 'company_user')
                    ->withPivot('status')
                    ->withTimestamps();
    }
}
