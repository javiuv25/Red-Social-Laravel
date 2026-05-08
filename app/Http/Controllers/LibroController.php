<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreValoracionRequest;
use App\Models\Libro;
use App\Models\Valoracion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LibroController extends Controller
{
    public function libros(): View
    {
        $libros = Libro::orderBy('titulo')->get();

        return view('libros', ['libros' => $libros]);
    }

    public function crear(): View
    {
        return view('libros_crear');
    }

    public function almacenar(Request $request): RedirectResponse
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'anio' => 'required|integer|min:1000|max:2100',
            'isbn' => 'required|string|max:32',
            'descripcion' => 'nullable|string|max:10000',
        ]);

        Libro::create([
            'titulo' => $request->titulo,
            'autor' => $request->autor,
            'editorial' => $request->editorial,
            'anio' => (int) $request->anio,
            'isbn' => $request->isbn,
            'descripcion' => $request->descripcion,
        ]);

        return redirect('/libros');
    }

    public function buscar(Libro $libro): View
    {
        return view('libro', ['libro' => $libro]);
    }

    public function mostrar_editar(Libro $libro): View
    {
        return view('libros_editar', ['libro' => $libro]);
    }

    public function editar_libro(Request $request, Libro $libro): RedirectResponse
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'anio' => 'required|integer|min:1000|max:2100',
            'isbn' => 'required|string|max:32',
            'descripcion' => 'nullable|string|max:10000',
        ]);
        

        $libro->titulo = $request->titulo;
        $libro->autor = $request->autor;
        $libro->editorial = $request->editorial;
        $libro->anio = (int) $request->anio;
        $libro->isbn = $request->isbn;
        $libro->descripcion = $request->descripcion;
        $libro->save();

        return redirect('/libros/'.$libro->id);
    }

    public function borrar_libro(Libro $libro): RedirectResponse
    {
        $libro->delete();

        return redirect('/libros');
    }

    public function valoraciones(Libro $libro): View
    {
        $valoraciones = $libro->valoraciones()->with('user')->latest()->get();

        return view('libro_valoraciones', [
            'libro' => $libro,
            'valoraciones' => $valoraciones,
        ]);
    }

    public function crear_valoracion(Libro $libro): View
    {
        return view('libro_valoracion_crear', ['libro' => $libro]);
    }

    public function almacenar_valoracion(StoreValoracionRequest $request, Libro $libro): RedirectResponse
    {
        Valoracion::create([
            'libro_id' => $libro->id,
            'user_id' => $request->user()->id,
            'puntuacion' => (int) $request->validated('puntuacion'),
            'comentario' => $request->validated('comentario'),
        ]);

        return redirect('/libros/'.$libro->id.'/valoraciones');
    }

    public function mostrar_valoracion(Libro $libro, Valoracion $valoracion): View
    {
        if ((int) $valoracion->libro_id !== (int) $libro->id) {
            abort(404);
        }

        $valoracion->load('user');

        return view('libro_valoracion', [
            'libro' => $libro,
            'valoracion' => $valoracion,
        ]);
    }
}
