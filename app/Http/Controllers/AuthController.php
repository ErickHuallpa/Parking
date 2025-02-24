<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AdministradorModel;
use App\Models\ConductorModel;
use App\Models\PersonalModel;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'contrasena' => 'required'
        ]);

        $administrador = AdministradorModel::where('email', $request->email)
                              ->where('contrasena', $request->contrasena)
                              ->first();

        $conductor = ConductorModel::where('email', $request->email)
                              ->where('contrasena', $request->contrasena)
                              ->first();

        $personal = PersonalModel::where('email', $request->email)
                                ->where('contrasena', $request->contrasena)
                                ->first();

        if ($administrador) {
            Auth::guard('web')->login($administrador);
            return redirect()->route('home')->with('success', 'Bienvenido Administrador');
        } elseif ($conductor) {
            Auth::guard('conductores')->login($conductor);
            return redirect()->route('home')->with('success', 'Bienvenido Conductor');
        } elseif ($personal) {
            Auth::guard('personales')->login($personal);
            return redirect()->route('home')->with('success', 'Bienvenido Personal');
        }else {
            return back()->withErrors(['error' => 'Credenciales incorrectas']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('home')->with('success', 'Sesión cerrada');
    }
}
