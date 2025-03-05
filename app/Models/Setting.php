<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'logo', 'custom_email_header', 'font_header', 'font_body'];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
