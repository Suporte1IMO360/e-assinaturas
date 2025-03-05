<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id', 'signer_id', 'event_type', 'ip_address', 'user_agent', 'device_info', 'additional_info'
    ];
}
