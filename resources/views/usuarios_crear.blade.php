<h1>Creacion de Usuarios</h1>

<form action="/usuarios/crear" method="POST">
    @csrf
    <p> Nombre: <input type="text" name="name"> </p>
    @foreach ($errors->get('name') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach
    <p> Email: <input type="text" name="email"> </p>
    @foreach ($errors->get('email') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach
    <p> Password: <input type="password" name="password"> </p>
    @foreach ($errors->get('password') as $error)
        <span style="color: red;">{{ $error }}</span>
    @endforeach
    <br>
    <input type="submit" value="Crear Usuario">
</form>
<!-- Muestra errores de validacion
@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
   @endif   
  -->  


