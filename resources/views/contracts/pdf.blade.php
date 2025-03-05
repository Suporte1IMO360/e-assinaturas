<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <title>Contrato #{{ $contract->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .content { margin-bottom: 30px; }
        .audit-log { border-top: 1px solid #000; margin-top: 20px; padding-top: 10px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 5px; text-align: left; }
    </style>
</head>
<body>
<div class="header">
    <h1>{{ $contract->template ? $contract->template->title : 'Contrato do Zero' }}</h1>
    <p>Data de Envio: {{ $contract->sent_at ? $contract->sent_at->format('d/m/Y H:i') : '-' }}</p>
</div>
<div class="content">
    {!! $contract->template ? $contract->template->body : 'Conteúdo do contrato do zero.' !!}
</div>
<div class="audit-log">
    <h3>Trilha de Auditoria</h3>
    <table>
        <thead>
        <tr>
            <th>Evento</th>
            <th>Signatário</th>
            <th>Data/Hora</th>
            <th>IP</th>
            <th>User Agent</th>
        </tr>
        </thead>
        <tbody>
        @foreach($contract->auditLogs as $log)
            <tr>
                <td>{{ $log->event_type }}</td>
                <td>{{ $log->signer_id ? optional($log->signer)->name : 'Geral' }}</td>
                <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $log->ip_address }}</td>
                <td>{{ $log->user_agent }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
