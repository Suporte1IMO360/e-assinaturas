<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use App\Mail\EnviarContratoMail;
use App\Models\User;
use App\Models\Contract;

class MailTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function email_de_contrato_e_disparado_apos_criacao()
    {
        Mail::fake();

        $user = User::factory()->create(['email' => '[email protected]']);
        $contract = Contract::factory()->create([
            'user_id' => $user->id,
            'status' => 'SENT',
            'value' => 0.49,
        ]);

        Mail::to($user->email)->send(new EnviarContratoMail($contract));

        Mail::assertSent(EnviarContratoMail::class, function ($mail) use ($user, $contract) {
            return $mail->hasTo($user->email) && $mail->contrato->id === $contract->id;
        });
    }
}
