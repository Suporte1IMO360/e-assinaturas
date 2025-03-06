@extends('layouts.app')

@section('title', 'Templates')

@section('content')
    <div x-data="{ search: '' }">
        <h1 class="mb-3">Templates</h1>
        <a href="{{ route('templates.create') }}" class="btn btn-primary mb-3">Novo Template</a>
        <input type="text" placeholder="Pesquisar templates..." x-model="search" class="form-control mb-3">
        <table class="table table-bordered">
            <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Criado em</th>
                <th>Ações</th>
            </tr>
            </thead>
            <tbody>
            @foreach($templates as $template)
                <tr x-show="search == '' || '{{ strtolower($template->title) }}'.includes(search.toLowerCase())">
                    <td>{{ $template->id }}</td>
                    <td>{{ $template->title }}</td>
                    <td>{{ $template->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('templates.show', $template->id) }}" class="btn btn-sm btn-info">Visualizar</a>
                        <a href="{{ route('templates.edit', $template->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('templates.destroy', $template->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Deseja realmente eliminar este template?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
