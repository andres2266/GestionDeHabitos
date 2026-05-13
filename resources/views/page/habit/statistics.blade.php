<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estadísticas generales</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="page-container">

        <h1 class="page-title">Estadísticas generales</h1>

        <p class="page-description">
            Resumen de tu progreso mensual 🚀
        </p>

        <div class="stats-grid">

            <!-- Porcentaje general -->
            <div class="stat-card">
                <h2 class="stat-title">Porcentaje de cumplimiento</h2>
                <p class="stat-value green">{{ $percentage }}%</p>
                <p class="stat-text">
                    Porcentaje total de hábitos completados este mes respecto a los que podrías haber completado.
                </p>
            </div>

            <!-- Total de logs -->
            <div class="stat-card">
                <h2 class="stat-title">Total completados este mes</h2>
                <p class="stat-value blue">{{ $totalLogsThisMonth }}</p>
                <p class="stat-text">
                    Número total de veces que marcaste hábitos como completados en lo que va del mes.
                </p>
            </div>

        </div>

        <a href="{{ route('home') }}" class="back-link">
            ← Volver al inicio
        </a>

    </div>

</body>

</html>
