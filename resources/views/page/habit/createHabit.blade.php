<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Crear hábito</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="form-page">

        <div class="form-card">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <h1 class="form-title">
                Nuevo hábito
            </h1>

            <p class="form-subtitle">
                Crea un nuevo hábito y mantén tu streak activo 🚀
            </p>

            <form action="{{ route('habits.store') }}" method="POST">
                @csrf

                <div class="form-group">

                    <label for="name" class="form-label">
                        Nombre del hábito
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-input"
                        value="{{ old('name') }}"
                    >

                    @error('name')
                        <p class="form-error">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="description" class="form-label">
                        Descripción
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        class="form-textarea"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <p class="form-error">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="form-group">

                    <label for="frequency" class="form-label">
                        Frecuencia
                    </label>

                    <select
                        id="frequency"
                        name="frequency"
                        class="form-select"
                    >

                        <option value="">
                            Seleccione una opción
                        </option>

                        <option
                            value="diario"
                            {{ old('frequency') == 'diario' ? 'selected' : '' }}
                        >
                            Diario
                        </option>

                        <option
                            value="semanal"
                            {{ old('frequency') == 'semanal' ? 'selected' : '' }}
                        >
                            Semanal
                        </option>

                        <option
                            value="mensual"
                            {{ old('frequency') == 'mensual' ? 'selected' : '' }}
                        >
                            Mensual
                        </option>

                    </select>

                    @error('frequency')
                        <p class="form-error">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="form-actions">

                    <button
                        type="submit"
                        class="submit-button"
                    >
                        Crear hábito
                    </button>

                    <a
                        href="{{ route('home') }}"
                        class="back-button"
                    >
                        Volver
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>