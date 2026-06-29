<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = ['user_id', 'name', 'industry'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function chatbots()
    {
        return $this->hasMany(Chatbot::class);
    }
}
