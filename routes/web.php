<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;


Route::get('/', function (Request $request) {

    $request->session()->forget('invitado'); 

    if (view()->exists('propiedades.login')) {
        return view('propiedades.login');
    }
    if (view()->exists('Propiedades.login')) {
        return view('Propiedades.login');
    }
    if (view()->exists('login')) {
        return view('login');
    }


    return response('
        <div style="font-family:sans-serif; max-width:500px; margin:50px auto; padding:30px; border:1px solid #e2e8f0; border-radius:12px; box-shadow:0 4px 6px -1px rgba(0,0,0,0.1);">
            <h2 style="color:#1e293b; margin-top:0;">Acceso de Emergencia</h2>
            <p style="color:#64748b; font-size:14px;">Laravel no encuentra el archivo físico <code>login.blade.php</code> en tus carpetas. No te preocupes, puedes entrar desde aquí:</p>
            <div style="margin-top:20px;">
                <a href="'.url('/propiedades').'" style="display:block; text-align:center; background:#2563eb; color:white; padding:12px; border-radius:8px; font-weight:bold; text-decoration:none; margin-bottom:10px;">Ingresar como Administrador</a>
                <a href="'.url('/invitado').'" style="display:block; text-align:center; background:#f1f5f9; color:#334155; padding:12px; border-radius:8px; font-weight:bold; text-decoration:none; border:1px solid #cbd5e1;">Ingresar como Invitado</a>
            </div>
        </div>
    ');
})->name('login');


Route::post('/login', function (Request $request) {
    if ($request->input('usuario') === 'admin' && $request->input('password') === 'admin') {
        $request->session()->forget('invitado'); 
        return redirect('/propiedades')->with('success', '¡Bienvenido de vuelta, Administrador!');
    }

    return redirect('/')->with('error', 'Credenciales incorrectas. Inténtalo de nuevo.');
});

Route::get('/invitado', function (Request $request) {
    $request->session()->put('invitado', true);
    return redirect('/propiedades');
});

Route::get('/logout', function (Request $request) {
    $request->session()->flush();
    return redirect('/')->with('success', 'Has cerrado sesión correctamente.');
})->name('logout');


$ctrl = class_exists('App\Http\Controllers\PropiedadController')
    ? 'App\Http\Controllers\PropiedadController'
    : 'App\Http\Controllers\PropertyController';

// CRUD
Route::get('/propiedades', $ctrl . '@index')->name('properties.index');
Route::get('/propiedades/crear', $ctrl . '@create')->name('properties.create');
Route::post('/propiedades', $ctrl . '@store')->name('properties.store');
Route::get('/propiedades/{id}/editar', $ctrl . '@edit')->name('properties.edit');
Route::put('/propiedades/{id}', $ctrl . '@update')->name('properties.update');
Route::delete('/propiedades/{id}', $ctrl . '@destroy')->name('properties.destroy');