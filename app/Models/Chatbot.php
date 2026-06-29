<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chatbot extends Model
{
    protected $fillable = [
        'business_id', 'name', 'tone', 'system_instructions', 
        'api_key', 'current_device', 'connection_status'
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }
}
