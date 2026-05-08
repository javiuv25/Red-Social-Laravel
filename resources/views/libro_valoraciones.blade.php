<h1>Valoraciones: {{ $libro->titulo }}</h1>

<p><a href="/libros/{{ $libro->id }}/valoraciones/crear">Nueva valoración</a></p>
<p><a href="/libros/{{ $libro->id }}">Volver al libro</a></p>

<ul>
    @foreach ($valoraciones as $v)
        <li>
            <a href="/libros/{{ $libro->id }}/valoraciones/{{ $v->id }}">
                {{ str_repeat('★', $v->puntuacion) }}{{ str_repeat('☆', 5 - $v->puntuacion) }}
            </a>
            — {{ $v->user->name }}
            @if ($v->comentario)
                — {{ \Illuminate\Support\Str::limit($v->comentario, 80) }}
            @endif
            <small>({{ $v->created_at->format('d/m/Y H:i') }})</small>
        </li>
    @endforeach
</ul>

@if ($valoraciones->isEmpty())
    <p>Aún no hay valoraciones. Sé el primero en <a href="/libros/{{ $libro->id }}/valoraciones/crear">comentar</a>.</p>
@endif
