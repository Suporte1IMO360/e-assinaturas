<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'template_id', 'status', 'sent_at', 'signed_at', 'value'];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function template() {
        return $this->belongsTo(Template::class);
    }
    public function signers() {
        return $this->hasMany(Signer::class);
    }
    public function auditLogs() {
        return $this->hasMany(AuditLog::class);
    }
}
