<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Streaks</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="home-container">

        <h1 class="home-title">
            Bienvenido {{ auth()->user()->name }}
        </h1>

        <p class="home-subtitle">
            Gestiona tus hábitos y mantén tus streaks activos 
        </p>

        <div class="home-actions">

            <a href="{{ route('habits.create') }}" class="home-link">
                Crear hábito
            </a>

            <a href="{{ route('habits.index') }}" class="home-link">
                Ver hábitos
            </a>

            <a href="{{ route('habits.statistics') }}" class="home-link">
                Estadisticas
            </a>
            
        </div>

    </div>

</body>

</html>
