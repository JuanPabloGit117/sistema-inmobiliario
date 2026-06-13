<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PropiedadController extends Controller
{
    private function getModel()
    {
        return class_exists('App\Models\Propiedad') 
            ? 'App\Models\Propiedad' 
            : 'App\Models\Property';
    }

    public function index()
    {
        $model = $this->getModel();
        $propiedades = $model::all();
        return view('propiedades.index', compact('propiedades'));
    }

    public function create()
    {
        $categorias = class_exists('App\Models\Categoria') 
            ? \App\Models\Categoria::all() 
            : collect();
            
        return view('propiedades.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'direccion' => 'required|string',
            'precio' => 'required|numeric',
        ]);

        $model = $this->getModel();
        $model::create($request->all());

        return redirect('/propiedades')->with('success', '¡Propiedad registrada con éxito!');
    }

    public function edit($id)
    {
        $model = $this->getModel();
        $propiedad = $model::findOrFail($id);
        
        $categorias = class_exists('App\Models\Categoria') 
            ? \App\Models\Categoria::all() 
            : collect();

        return view('propiedades.edit', compact('propiedad', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'direccion' => 'required|string',
            'precio' => 'required|numeric',
        ]);

        $model = $this->getModel();
        $propiedad = $model::findOrFail($id);
        $propiedad->update($request->all());

        return redirect('/propiedades')->with('success', '¡Propiedad actualizada correctamente!');
    }

    public function destroy($id)
    {
        $model = $this->getModel();
        $propiedad = $model::findOrFail($id);
        $propiedad->delete();

        return redirect('/propiedades')->with('success', '¡Propiedad eliminada del catálogo!');
    }
}