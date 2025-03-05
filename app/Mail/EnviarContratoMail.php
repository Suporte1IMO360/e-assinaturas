<?php

namespace App\Mail;

use App\Models\Contract;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnviarContratoMail extends Mailable
{
    use Queueable, SerializesModels;

    public Contract $contrato;

    /**
     * Create a new message instance.
     */
    public function __construct(Contract $contrato)
    {
        $this->contrato = $contrato;
    }
    public function build(): EnviarContratoMail
    {
        return $this->subject('Novo Contrato para Assinatura')
            ->markdown('emails.enviar_contrato', [
                'contrato' => $this->contrato,
                'link' => route('contracts.show', $this->contrato->id)
            ]);
    }
}
