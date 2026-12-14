<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'brand_name',
        'whatsapp_number',
        'whatsapp_template',
        'instagram_handle',
        'facebook_name',
        'email',
        'contact_phone',
    ];
}
