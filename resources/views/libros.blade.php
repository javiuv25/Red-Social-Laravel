<h1>Listado de libros</h1>
<p><a href="/libros/crear">Crear libro</a></p>
<ul>
    @foreach ($libros as $libro)
        <li>
            <a href="/libros/{{ $libro->id }}">{{ $libro->titulo }}</a>
            — {{ $libro->autor }}
            <a href="/libros/{{ $libro->id }}/editar">Editar</a>
            <form action="/libros/{{ $libro->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <input type="submit" value="Eliminar">
            </form>
        </li>
    @endforeach
</ul>
<p><a href="/usuarios">Usuarios</a></p>
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <input type="submit" value="Cerrar sesión">
</form>
