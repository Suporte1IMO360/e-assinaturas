<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    /**
     * Exibe as configurações do utilizador.
     */
    public function index()
    {
        $setting = Setting::firstOrCreate(
            ['user_id' => Auth::id()],
            [] // Valores padrão, se necessário
        );
        return view('settings.index', compact('setting'));
    }

    /**
     * Atualiza as configurações do utilizador.
     */
    public function update(Request $request)
    {
        $setting = Setting::where('user_id', Auth::id())->firstOrFail();
        $data = $request->validate([
            'logo'                => 'nullable|image|max:2048',
            'custom_email_header' => 'nullable|string',
            'font_header'         => 'nullable|string',
            'font_body'           => 'nullable|string',
        ]);

        // Se houver upload de logo, armazenar no disco 'public'
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $setting->update($data);

        return redirect()->route('settings.index')->with('success', 'Configurações atualizadas com sucesso.');
    }
}
