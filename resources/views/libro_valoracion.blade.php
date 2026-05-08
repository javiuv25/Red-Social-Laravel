<h1>Valoración del libro «{{ $libro->titulo }}»</h1>

<p>
    <strong>Puntuación:</strong>
    {{ str_repeat('★', $valoracion->puntuacion) }}{{ str_repeat('☆', 5 - $valoracion->puntuacion) }}
    ({{ $valoracion->puntuacion }}/5)
</p>
<p><strong>Usuario:</strong> {{ $valoracion->user->name }}</p>
<p><strong>Fecha:</strong> {{ $valoracion->created_at->format('d/m/Y H:i') }}</p>
@if ($valoracion->comentario)
    <p><strong>Comentario:</strong></p>
    <p>{{ $valoracion->comentario }}</p>
@else
    <p><em>Sin comentario de texto.</em></p>
@endif

<p><a href="/libros/{{ $libro->id }}/valoraciones">Volver al listado de valoraciones</a></p>
<p><a href="/libros/{{ $libro->id }}">Volver al libro</a></p>
