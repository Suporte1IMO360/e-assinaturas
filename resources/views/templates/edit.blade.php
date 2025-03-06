@extends('layouts.app')

@section('title', 'Editar Template')

@section('content')
    <div x-data="editorComponent()">
        <h1 class="mb-3">Editar Template</h1>
        <form action="{{ route('templates.update', $template->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="title" class="form-label fw-bold">Título:</label>
                <input type="text" name="title" id="title" required class="form-control" value="{{ $template->title }}">
            </div>
            <div class="mb-3">
                <label for="body" class="form-label fw-bold">Conteúdo:</label>
                <textarea name="body" id="body" rows="10" required class="form-control">{{ $template->body }}</textarea>
                <div class="mt-2">
                    <button type="button" @click="insertPlaceholder('{{ '{{nome_signatario}}' }}')" class="btn btn-secondary btn-sm">Inserir {{ '{{nome_signatario}}' }}</button>
                    <button type="button" @click="insertPlaceholder('{{ '{{email_signatario}}' }}')" class="btn btn-secondary btn-sm">Inserir {{ '{{email_signatario}}' }}</button>
                </div>
            </div>
            <div class="mb-3">
                <label for="passaportilite" class="form-label fw-bold">Passaportilite (opcional):</label>
                <input type="text" name="passaportilite" id="passaportilite" class="form-control" value="{{ $template->passaportilite }}">
            </div>
            <button type="submit" class="btn btn-primary">Atualizar Template</button>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        function editorComponent() {
            return {
                insertPlaceholder(text) {
                    let textarea = document.getElementById('body');
                    let start = textarea.selectionStart;
                    let end = textarea.selectionEnd;
                    let currentText = textarea.value;
                    textarea.value = currentText.substring(0, start) + text + currentText.substring(end);
                    textarea.selectionStart = textarea.selectionEnd = start + text.length;
                    textarea.focus();
                }
            }
        }
    </script>
@endsection
