<h1> Listado de Usuarios </h1>
<p><a href="/libros">Libros</a></p>
<ul>
    @foreach($usuarios as $usuario)
        <li>
            <a href="/usuarios/{{ $usuario->id }}">
                {{ $usuario->name }} - </a> {{ $usuario->email }} -

            <a href="/usuarios/{{ $usuario->id }}/editar">Editar</a>
            <form action="/usuarios/{{ $usuario->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <input type="submit" value="Eliminar">
            </form>
        </li>
    @endforeach
</ul>
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <input type="submit" value="Cerrar sesión">
</form>
