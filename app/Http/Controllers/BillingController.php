<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    /**
     * Exibe o dashboard de faturação do utilizador.
     */
    public function index()
    {
        $transactions = Billing::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        // Supondo que o saldo atual seja calculado a partir das transações
        $saldo = Billing::where('user_id', Auth::id())->sum('amount');

        return view('billing.index', compact('transactions', 'saldo'));
    }

    /**
     * Processa a adição de fundos.
     */
    public function addFunds(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        Billing::create([
            'user_id'          => Auth::id(),
            'transaction_type' => 'recharge',
            'amount'           => $request->amount,
            'transaction_date' => now(),
            'stripe_charge_id' => 'simulado', // Substituir com o ID real se integrar com Stripe
        ]);

        return redirect()->route('billing.index')->with('success', 'Fundos adicionados com sucesso.');
    }
}
