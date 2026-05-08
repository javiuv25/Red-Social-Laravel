<h1>Crear libro</h1>

<form action="/libros/crear" method="POST">
    @csrf
    <p>Título: <input type="text" name="titulo" value="{{ old('titulo') }}"></p>
    @foreach ($errors->get('titulo') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>Autor: <input type="text" name="autor" value="{{ old('autor') }}"></p>
    @foreach ($errors->get('autor') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>Editorial: <input type="text" name="editorial" value="{{ old('editorial') }}"></p>
    @foreach ($errors->get('editorial') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>Año: <input type="number" name="anio" value="{{ old('anio') }}"></p>
    @foreach ($errors->get('anio') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>ISBN: <input type="text" name="isbn" value="{{ old('isbn') }}"></p>
    @foreach ($errors->get('isbn') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p>Descripción:<br>
        <textarea name="descripcion" rows="4" cols="50">{{ old('descripcion') }}</textarea>
    </p>
    @foreach ($errors->get('descripcion') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p><input type="submit" value="Guardar"></p>
</form>
<p><a href="/libros">Volver al listado</a></p>
