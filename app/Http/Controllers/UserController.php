<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function usuarios()
    {
        $usuarios = User::all();

        return view('usuarios', [
            "usuarios" => $usuarios
        ]);
    }

    public function crear()
    {
        return view('usuarios_crear');
    }

    public function buscar($id)
    {
        $usuario = User::find($id);

        return view('usuario', [
            "usuario" => $usuario
        ]);
    }

    public function mostrar_editar($id)
    {
        $usuario = User::findOrFail($id);

        return view('usuarios_editar', [
            "usuario" => $usuario
        ]);
    }

    public function almacenar(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return redirect('/usuarios');
    }

    public function editar_usuario(Request $request, $id)
    {
        //$request->validate([
        //    'name' => 'required|max:255',
        //    'email' => 'required|email|unique:users,email,' . $id,
        //   'password' => 'nullable|min:4',
        // ]);

        $usuario = User::findOrFail($id);
        $usuario->name = $request->name;
        $usuario->email = $request->email;

        if ($request->password) {
            $usuario->password = bcrypt($request->password);
        }

        $usuario->save();

        return redirect('usuarios/' . $id);
    }

    public function borrar_usuario($id)
    {
        $usuario = User::findOrFail($id);
        $usuario->delete();

        return redirect('/usuarios');
    }
}