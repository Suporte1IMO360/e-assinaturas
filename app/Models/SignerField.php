<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SignerField extends Model
{
    use HasFactory;

    protected $fillable = ['signer_id', 'field_type', 'label', 'value', 'is_required'];

    public function signer() {
        return $this->belongsTo(Signer::class);
    }
}
