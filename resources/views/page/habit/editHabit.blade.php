<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar hábito</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="form-page">
        <div class="form-card">

            <h1 class="form-title">Editar hábito</h1>

            <p class="form-subtitle">Modifica los datos de tu hábito</p>

            <form action="{{ route('habits.update', $habit->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nombre del hábito</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $habit->name) }}">
                    @error('name')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Descripción</label>
                    <textarea name="description" class="form-textarea">{{ old('description', $habit->description) }}</textarea>
                    @error('description')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Frecuencia</label>
                    <select name="frequency" class="form-select">
                        <option value="diario" {{ old('frequency', $habit->frequency) == 'diario' ? 'selected' : '' }}>Diario</option>
                        <option value="semanal" {{ old('frequency', $habit->frequency) == 'semanal' ? 'selected' : '' }}>Semanal</option>
                        <option value="mensual" {{ old('frequency', $habit->frequency) == 'mensual' ? 'selected' : '' }}>Mensual</option>
                    </select>
                    @error('frequency')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-actions">
                    <button type="submit" class="submit-button">Actualizar</button>
                    <a href="{{ route('home') }}" class="back-button">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
