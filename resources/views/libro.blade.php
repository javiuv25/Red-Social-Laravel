<h1>{{ $libro->titulo }}</h1>

<p><strong>Autor:</strong> {{ $libro->autor }}</p>
<p><strong>Editorial:</strong> {{ $libro->editorial }}</p>
<p><strong>Año:</strong> {{ $libro->anio }}</p>
<p><strong>ISBN:</strong> {{ $libro->isbn }}</p>
@if ($libro->descripcion)
    <p><strong>Descripción:</strong> {{ $libro->descripcion }}</p>
@endif

<p>
    <a href="/libros/{{ $libro->id }}/valoraciones">Ver valoraciones</a>
    —
    <a href="/libros/{{ $libro->id }}/valoraciones/crear">Comentar / valorar</a>
</p>
<p><a href="/libros">Volver al listado de libros</a></p>
