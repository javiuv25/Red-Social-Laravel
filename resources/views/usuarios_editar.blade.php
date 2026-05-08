<h1>Editar Usuario</h1>

<form action="/usuarios/{{ $usuario->id }}" method="POST">
    @csrf
    @method('PUT')
    <p> Nombre: <input type="text" name="name" value="{{ $usuario->name }}"> </p>
        @foreach ($errors->get('name') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p> Email: <input type="text" name="email" value="{{ $usuario->email }}"> </p>
        @foreach ($errors->get('email') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach

    <p> Password: <input type="password" name="password"> </p>
        @foreach ($errors->get('password') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach
    <br>    
    <input type="submit" value="Actualizar Usuario">
</form>