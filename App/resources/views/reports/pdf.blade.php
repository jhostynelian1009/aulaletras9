<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Académico — AulaLetras 9</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0d6efd; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #0d6efd; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        .table th, .table td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        .table th { background-color: #f8f9fa; font-weight: bold; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .badge { padding: 3px 6px; border-radius: 3px; background-color: #e9ecef; }
    </style>
</head>
<body>
    <div class="header">
        <h2>PLATAFORMA AULALETRAS 9</h2>
        <div>Reporte Académico Oficial de Calificaciones</div>
        <div style="font-size: 9px; color: #666;">Fecha de Emisión: {{ date('d/m/Y H:i:s') }}</div>
    </div>

    @if ($reportData['role'] === 'student')
        <h3>Estudiante: {{ $reportData['student']->name }}</h3>
        <p>Promedio General: <strong>{{ $reportData['average'] }} / 10.00</strong></p>

        <table class="table">
            <thead>
                <tr>
                    <th>Actividad</th>
                    <th>Tipo</th>
                    <th>Nota Obtenida</th>
                    <th>Puntaje Máx.</th>
                    <th>Porcentaje (%)</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reportData['grades'] as $g)
                    <tr>
                        <td>{{ $g['activity'] }}</td>
                        <td>{{ $g['type'] }}</td>
                        <td>{{ $g['score'] !== null ? number_format($g['score'], 2) : '—' }}</td>
                        <td>{{ number_format($g['max_score'], 2) }}</td>
                        <td>{{ $g['percentage'] !== null ? $g['percentage'] . '%' : '—' }}</td>
                        <td>{{ $g['status'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <h3>Paralelo: {{ $reportData['selectedParallel']->course->name ?? '' }} — {{ $reportData['selectedParallel']->name ?? '' }}</h3>
        <p>Promedio Promedial del Paralelo: <strong>{{ $reportData['institutionalAverage'] }} / 10.00</strong></p>

        @foreach ($reportData['studentsReport'] as $sr)
            <div style="margin-top: 15px; margin-bottom: 5px; font-size: 12px; font-weight: bold; color: #0d6efd;">
                Estudiante: {{ $sr['student']->name }} (Código: {{ $sr['student']->institutional_code }}) — Promedio: {{ $sr['average'] }}
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Actividad</th>
                        <th>Tipo</th>
                        <th>Nota Obtenida</th>
                        <th>Puntaje Máx.</th>
                        <th>Porcentaje (%)</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sr['grades'] as $g)
                        <tr>
                            <td>{{ $g['activity'] }}</td>
                            <td>{{ $g['type'] }}</td>
                            <td>{{ $g['score'] !== null ? number_format($g['score'], 2) : '—' }}</td>
                            <td>{{ number_format($g['max_score'], 2) }}</td>
                            <td>{{ $g['percentage'] !== null ? $g['percentage'] . '%' : '—' }}</td>
                            <td>{{ $g['status'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endif
</body>
</html>
