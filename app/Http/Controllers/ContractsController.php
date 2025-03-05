<?php

namespace App\Http\Controllers;

use App\Mail\EnviarContratoMail;
use App\Models\Contract;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ContractsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Mail::to($contract->user->email)->send(new EnviarContratoMail($contract));

        AuditService::logEvent(
            $contract->id,
            null,
            'Sent',
            ['info' => 'Contrato enviado para os signatários'],
            $request
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function downloadPdf($id)
    {
        $contract = Contract::with(['template', 'signers', 'auditLogs'])->where('user_id', Auth::id())->findOrFail($id);

        $pdf = Pdf::loadView('contracts.pdf', compact('contract'));

        return $pdf->download("contrato_{$contract->id}.pdf");
    }
}
