<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditService
{
    public static function logEvent($contractId, $signerId = null, $eventType, $additionalInfo = [], Request $request = null)
    {
        $ip = $request ? $request->ip() : request()->ip();
        $userAgent = $request ? $request->header('User-Agent') : request()->header('User-Agent');

        AuditLog::create([
            'contract_id' => $contractId,
            'signer_id' => $signerId,
            'event_type' => $eventType,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'device_info' => json_encode($additionalInfo),
            'additional_info' => json_encode($additionalInfo),
        ]);
    }
}
