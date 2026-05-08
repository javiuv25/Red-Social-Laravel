<h1>Editar libro</h1>

<form action="/libros/{{ $libro->id }}" method="POST">
    @csrf
    @method('PUT')
    <p>Título: <input type="text" name="titulo" value="{{ old('titulo', $libro->titulo) }}"></p>
    @foreach ($errors->get('titulo') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>Autor: <input type="text" name="autor" value="{{ old('autor', $libro->autor) }}"></p>
    @foreach ($errors->get('autor') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>Editorial: <input type="text" name="editorial" value="{{ old('editorial', $libro->editorial) }}"></p>
    @foreach ($errors->get('editorial') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>Año: <input type="number" name="anio" value="{{ old('anio', $libro->anio) }}"></p>
    @foreach ($errors->get('anio') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>ISBN: <input type="text" name="isbn" value="{{ old('isbn', $libro->isbn) }}"></p>
    @foreach ($errors->get('isbn') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>Descripción:<br>
        <textarea name="descripcion" rows="4" cols="50">{{ old('descripcion', $libro->descripcion) }}</textarea>
    </p>
    @foreach ($errors->get('descripcion') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p><input type="submit" value="Actualizar"></p>
</form>
<p><a href="/libros/{{ $libro->id }}">Volver al libro</a></p>
