<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApiLog extends Model
{
    protected $fillable = ['api_key_id', 'endpoint', 'ip_address', 'status_code'];

    public function apiKey()
    {
        return $this->belongsTo(ApiKey::class);
    }
}
