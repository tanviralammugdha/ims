<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'user_id',       
        'db_name',
        'db_host',
        'db_port',
        'db_username',
        'db_password'
    ];

    // Owner/Admin relation
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Users relation (many-to-many)
    public function users()
    {
        return $this->belongsToMany(User::class, 'company_user')
                    ->withPivot('role','status')
                    ->withTimestamps();
    }

    // CompanyUser relation
    public function companyUsers()
    {
        return $this->hasMany(CompanyUser::class,'company_id');
    }
}
