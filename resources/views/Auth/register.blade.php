{{-- resources/views/auth/register.blade.php --}}

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
</head>
<body>

    <h1>Registro</h1>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Usuario</label>
            <input type="text" name="name" id="name"value="{{ old('name') }}">

            @error('name') <p>{{ $message }} </p> @enderror
        </div>

        <div>
            <label for="email">Correo</label>

            <input type="email"name="email"id="email"value="{{ old('email') }}">

            @error('email') <p>{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password">Contraseña</label>

            <input type="password" name="password"id="password">

            @error('password') <p>{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation"> Confirmar contraseña </label>

            <input type="password" name="password_confirmation" id="password_confirmation">
        </div>

        <button type="submit"> Registrarse </button>

    </form>

    <a href="{{ route('login') }}"> Ya tengo cuenta </a>

</body>
</html>