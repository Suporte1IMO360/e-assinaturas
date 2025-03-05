<?php

namespace App\Http\Controllers;

use App\Models\Signer;
use App\Services\AuditService;
use Illuminate\Http\Request;

class SignerController extends Controller
{
    /**
     * Exibe a página de assinatura para o signatário, identificado pelo token (código de segurança).
     */
    public function show($token)
    {
        $signer = Signer::where('security_code', $token)->firstOrFail();

        // Atualizar o estado para "Viewed" e registar dados (IP, User Agent)
        $signer->update([
            'status'     => 'Viewed',
            'ip_address' => request()->ip(),
            'user_agent' => request()->header('User-Agent'),
        ]);

        // Registar o evento de visualização na auditoria
        AuditService::logEvent(
            $signer->contract_id,
            $signer->id,
            'Viewed',
            ['info' => 'Signatário visualizou o contrato'],
            request()
        );

        return view('signers.sign', compact('signer'));
    }

    /**
     * Processa a assinatura do signatário.
     */
    public function sign(Request $request, $token)
    {
        $signer = Signer::where('security_code', $token)->firstOrFail();

        $request->validate([
            'signature' => 'required', // Pode ser texto ou dados da assinatura
        ]);

        // Atualizar o estado para "Signed" e registar dados
        $signer->update([
            'status'     => 'Signed',
            'signed_at'  => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        // Registar o evento de assinatura na auditoria
        AuditService::logEvent(
            $signer->contract_id,
            $signer->id,
            'Signed',
            ['signature' => $request->signature],
            $request
        );

        return redirect()->route('signers.thankyou')->with('success', 'Assinatura realizada com sucesso.');
    }

    /**
     * Processa a rejeição do contrato pelo signatário.
     */
    public function reject(Request $request, $token)
    {
        $signer = Signer::where('security_code', $token)->firstOrFail();

        // Atualizar o estado para "Rejected" e registar dados
        $signer->update([
            'status'     => 'Rejected',
            'ip_address' => $request->ip(),
            'user_agent' => $request->header('User-Agent'),
        ]);

        // Registar o evento de rejeição na auditoria
        AuditService::logEvent(
            $signer->contract_id,
            $signer->id,
            'Rejected',
            ['info' => 'Signatário rejeitou o contrato'],
            $request
        );

        return redirect()->route('signers.thankyou')->with('error', 'Rejeitaste o contrato.');
    }

    /**
     * Exibe a página de agradecimento após a assinatura ou rejeição.
     */
    public function thankyou()
    {
        return view('signers.thankyou');
    }
}
