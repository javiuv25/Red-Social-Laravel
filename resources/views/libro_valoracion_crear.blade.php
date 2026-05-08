<h1>Valorar: {{ $libro->titulo }}</h1>

<form action="/libros/{{ $libro->id }}/valoraciones" method="POST">
    @csrf
    <p>
        Puntuación (1–5 estrellas):
        <select name="puntuacion">
            @for ($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" @selected((int) old('puntuacion', 5) === $i)>{{ $i }}</option>
            @endfor
        </select>
    </p>
    @foreach ($errors->get('puntuacion') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>Comentario:<br>
        <textarea name="comentario" rows="5" cols="50">{{ old('comentario') }}</textarea>
    </p>
    @foreach ($errors->get('comentario') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p><input type="submit" value="Publicar valoración"></p>
</form>
<p><a href="/libros/{{ $libro->id }}/valoraciones">Volver a valoraciones</a></p>
