<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Signer extends Model
{
    use HasFactory;

    protected $fillable = ['contract_id', 'name', 'email', 'order', 'status', 'security_code', 'signed_at', 'ip_address', 'user_agent'];

    public function contract() {
        return $this->belongsTo(Contract::class);
    }
    public function fields() {
        return $this->hasMany(SignerField::class);
    }
}
