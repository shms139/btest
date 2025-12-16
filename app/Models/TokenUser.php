<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class TokenUser extends Model
{
    protected $table = 'token_user';
    protected $fillable = ['user_id', 'uu_id', 'token'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
