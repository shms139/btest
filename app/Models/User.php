<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    public $incrementing = false; // لأننا نستخدم UUID
    protected $keyType = 'string';

    protected $fillable = ['id', 'name', 'email', 'password'];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = Str::uuid(); // إنشاء UUID تلقائي عند الإنشاء
        });
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(TokenUser::class, 'user_id');
    }
}
