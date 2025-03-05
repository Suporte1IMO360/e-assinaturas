<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemplatesController extends Controller
{

    /**
     * Lista todos os templates do utilizador autenticado.
     */
    public function index()
    {
        $templates = Template::where('user_id', Auth::id())->get();
        return view('templates.index', compact('templates'));
    }

    /**
     * Exibe o formulário para criar um novo template.
     */
    public function create()
    {
        return view('templates.create');
    }

    /**
     * Armazena um novo template.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'body' => 'required',
        ]);
        Template::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'body' => $request->body,
            'passaportilite' => $request->passaportilite,
        ]);

        return redirect()->route('templates.index')->with('success', 'Template criado com sucesso.');
    }

    /**
     * Exibe os detalhes de um template.
     */
    public function show($id)
    {
        $template = Template::where('user_id', Auth::id())->findOrFail($id);
        return view('templates.show', compact('template'));
    }

    /**
     * Exibe o formulário de edição de um template.
     */
    public function edit($id)
    {
        $template = Template::where('user_id', Auth::id())->findOrFail($id);
        return view('templates.edit', compact('template'));
    }

    /**
     * Atualiza um template existente.
     */
    public function update(Request $request, $id)
    {
        $template = Template::where('user_id', Auth::id())->findOrFail($id);
        $request->validate([
            'title' => 'required|string',
            'body' => 'required',
        ]);

        $template->update([
            'title' => $request->title,
            'body' => $request->body,
            'passaportilite' => $request->passaportilite,
        ]);

        return redirect()->route('templates.index')->with('success', 'Template atualizado com sucesso.');
    }

    /**
     * Elimina um template.
     */
    public function destroy($id)
    {
        $template = Template::where('user_id', Auth::id())->findOrFail($id);
        $template->delete();

        return redirect()->route('templates.index')->with('success', 'Template eliminado com sucesso.');
    }
}
