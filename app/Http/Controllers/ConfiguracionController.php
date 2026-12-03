<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConfiguracionController extends Controller
{
    public function index()
    {
        $configuracion = Configuracion::firstOrCreate(
            [], // Búsqueda
            [
                'institucion' => 'IME',
                'descripcion' => '',
                'objetivos' => '',
                'color_1' => '#007bff',
                'color_2' => '#6c757d',
                'color_3' => '#28a745',
                'color_4' => '#dc3545',
                'color_5' => '#ffc107',
                'color_6' => '#17a2b8',
                'color_7' => '#6f42c1',
                'color_8' => '#e83e8c',
                'color_9' => '#fd7e14',
                'color_10' => '#20c997',
                'icono' => '',
                'logo_principal' => '',
                'logo_secundario' => '',
                'logo_terciario' => '',
            ] 
        );
        return view('configuracion.edit', compact('configuracion'));
    }

    // Actualizar los datos
    public function update(Request $request)
    {
        $configuracion = Configuracion::first();
        
        if (!$configuracion) {
            $configuracion = Configuracion::create([]);
        }

        $request->validate([
            'institucion' => 'required|string|max:191',
            'descripcion' => 'nullable|string',
            'objetivos' => 'nullable|string',
            'icono' => 'nullable|string|max:191',
            'logo_principal' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_secundario' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'logo_terciario' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->except(['logo_principal', 'logo_secundario', 'logo_terciario']);

        // Manejo de los 3 logos
        foreach (['logo_principal', 'logo_secundario', 'logo_terciario'] as $logo) {
            if ($request->hasFile($logo)) {
                // Borrar logo anterior si existe
                if ($configuracion->$logo && Storage::disk('public')->exists($configuracion->$logo)) {
                    Storage::disk('public')->delete($configuracion->$logo);
                }
                // Guardar nuevo logo
                $data[$logo] = $request->file($logo)->store('logos', 'public');
            }
        }

        $configuracion->update($data);

        return redirect()->route('configuracions.index')
                         ->with('success', 'Configuración actualizada correctamente.');
    }
}