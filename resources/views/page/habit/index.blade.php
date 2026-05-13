<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Mis hábitos</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="page-container">

        <h1 class="page-title">
            Mis hábitos
        </h1>

        <p class="page-description">
            Gestiona y completa tus hábitos diarios 🚀
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <div class="top-actions">
            <a href="{{ route('habits.create') }}" class="primary-button">
                Crear nuevo hábito
            </a>
        </div>

        @if ($habits->isEmpty())

            <div class="empty-message">
                <p>No tienes hábitos creados.</p>
            </div>
        @else
            <div class="habits-grid">

                @foreach ($habits as $habit)
                    <div class="habit-card">

                        <h2 class="habit-title">
                            {{ $habit->name }}
                        </h2>

                        <p class="habit-description">
                            {{ $habit->description }}
                        </p>

                        <p class="habit-frequency">
                            Frecuencia:
                            <strong>{{ $habit->frequency }}</strong>
                        </p>

                        <form action="{{ route('habits.complete', $habit) }}" method="POST">
                            @csrf

                            <button type="submit" class="complete-button">
                                Marcar como cumplido
                            </button>
                        </form>

                        <form action="{{ route('habits.destroy', $habit->id) }}" method="POST"
                            onsubmit="return confirm('¿Seguro que deseas eliminar este hábito?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-button">Eliminar</button>
                        </form>
                        <a href="{{ route('habits.edit', $habit->id) }}" class="edit-button">Editar</a>                       
                    </div>
                @endforeach
            </div>

        @endif
        <a href="{{ route('home') }}" class="back-link">
            ← Volver al inicio
        </a>
    </div>
</body>

</html>
