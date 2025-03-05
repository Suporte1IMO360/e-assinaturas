@component('mail::message')
    # Novo Contrato Disponível

    Caro(a) Utilizador(a),

    Foi-lhe enviado o contrato **"{{ $contrato->template ? $contrato->template->title : 'Contrato do Zero' }}"** para assinatura. Por favor, clique no botão abaixo para aceder ao contrato:

    @component('mail::button', ['url' => $link])
        Visualizar Contrato
    @endcomponent

    Cumprimentos,<br>
    {{ config('app.name') }}
@endcomponent
