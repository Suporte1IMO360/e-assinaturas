<?php

namespace App\Http\Controllers;

use App\Mail\EnviarContratoMail;
use App\Models\Contract;
use App\Models\Template;
use App\Services\AuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ContractsController extends Controller
{
    /**
     * Lista todos os contratos do utilizador autenticado.
     */
    public function index()
    {
        $contracts = Contract::where('user_id', Auth::id())->get();
        return view('contracts.index', compact('contracts'));
    }

    /**
     * Exibe o formulário para criar um novo contrato (do zero ou a partir de um template).
     */
    public function create()
    {
        $templates = Template::where('user_id', Auth::id())->get();
        return view('contracts.create', compact('templates'));
    }

    /**
     * Armazena um novo contrato.
     */
    public function store(Request $request)
    {
        $request->validate([
            'template_id' => 'nullable|exists:templates,id',
            'status' => 'required|in:Draft,SENT,Viewed,Signed,Rejected',
            'value' => 'required|numeric',
        ]);

        $contract = Contract::create([
            'user_id' => Auth::id(),
            'template_id' => $request->template_id,
            'status' => $request->status,
            'value' => $request->value,
            'sent_at' => $request->sent_at ? Carbon::parse($request->sent_at) : null,
        ]);

        // Se o contrato for enviado (status SENT), registe o evento e envie o email
        if ($contract->status === 'SENT') {
            AuditService::logEvent(
                $contract->id,
                null,
                'Sent',
                ['info' => 'Contrato enviado para os signatários'],
                $request
            );
            // Enviar email ao criador (pode ser adaptado para enviar a cada signatário)
            Mail::to(Auth::user()->email)->send(new EnviarContratoMail($contract));
        }

        return redirect()->route('contracts.index')->with('success', 'Contrato criado com sucesso.');
    }

    /**
     * Exibe os detalhes de um contrato.
     */
    public function show($id)
    {
        $contract = Contract::where('user_id', Auth::id())->findOrFail($id);
        return view('contracts.show', compact('contract'));
    }

    /**
     * Gera e envia o PDF do contrato.
     */
    public function downloadPdf($id)
    {
        $contract = Contract::with(['template', 'signers', 'auditLogs'])->where('user_id', Auth::id())->findOrFail($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('contracts.pdf', compact('contract'));
        return $pdf->download("contrato_{$contract->id}.pdf");
    }
}
