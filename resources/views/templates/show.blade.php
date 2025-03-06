@extends('layouts.app')

@section('title', 'Visualizar Template')

@section('content')
    <h1 class="mb-3">Visualizar Template</h1>
    <div class="card">
        <div class="card-header">
            <h2>{{ $template->title }}</h2>
        </div>
        <div class="card-body">
            <div class="mb-3">
                {!! $template->body !!}
            </div>
            @if($template->passaportilite)
                <p><strong>Passaportilite:</strong> {{ $template->passaportilite }}</p>
            @endif
        </div>
    </div>
    <a href="{{ route('templates.edit', $template->id) }}" class="btn btn-secondary mt-3">Editar Template</a>
@endsection
