<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Iniciar sesión</h1>
    <form action="{{ route('login.store') }}" method="POST">

        @csrf

        <div>
            <label for="email">Correo</label>

            <input type="email" name="email" id="email" value="{{ old('email') }}">

            @error('email') <p>{{ $message }}</p> @enderror
        </div>

        <br>

        <div> <label for="password"> Contraseña </label> <input type="password" name="password"id="password" >

            @error('password') <p>{{ $message }}</p> @enderror </div> <br>

        <button type="submit"> Iniciar sesión </button>

    </form>

    <br>
    
    <a href="{{ route('register') }}"> Crear cuenta </a>

</body>
</html>