@extends('layouts.app')

@section('title', 'Reportes de Rendimiento Académico')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Reportes de Rendimiento Académico</h3>
        <p class="text-muted mb-0">Consolidado de calificaciones y promedio general</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.export.pdf', request()->query()) }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Exportar PDF
        </a>
        <a href="{{ route('reports.export.xlsx', request()->query()) }}" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel me-1"></i> Exportar Excel (XLSX)
        </a>
    </div>
</div>

@if ($reportData['role'] !== 'student')
    <!-- Filtros de Búsqueda -->
    <div class="card al-card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Año Lectivo</label>
                    <select name="academic_year_id" class="form-select">
                        <option value="">Todos los años</option>
                        @foreach ($reportData['years'] as $yr)
                            <option value="{{ $yr->id }}" {{ ($filters['academic_year_id'] ?? '') == $yr->id ? 'selected' : '' }}>{{ $yr->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Nivel / Curso</label>
                    <select name="course_id" class="form-select">
                        <option value="">Todos los cursos</option>
                        @foreach ($reportData['courses'] as $cr)
                            <option value="{{ $cr->id }}" {{ ($filters['course_id'] ?? '') == $cr->id ? 'selected' : '' }}>{{ $cr->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Paralelo</label>
                    <select name="parallel_id" class="form-select">
                        @foreach ($reportData['parallels'] as $pl)
                            <option value="{{ $pl->id }}" {{ ($reportData['selectedParallel']->id ?? null) == $pl->id ? 'selected' : '' }}>
                                {{ $pl->course->name }} — {{ $pl->name }} ({{ $pl->academicYear->name }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 fw-semibold"><i class="bi bi-filter me-1"></i> Filtrar</button>
                </div>
            </form>
        </div>
    </div>
@endif

@if ($reportData['role'] === 'student')
    <div class="card al-card mb-4 shadow-sm">
        <div class="card-header al-card-header bg-primary text-white p-3 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0 text-white">Mi Reporte Académico Individual</h5>
            <span class="badge bg-light text-primary fs-6">Promedio General: {{ $reportData['average'] }} / 10.00</span>
        </div>
        <div class="card-body p-0">
            @if (empty($reportData['grades']))
                @include('components.empty-state', ['title' => 'Sin registros', 'message' => 'No existen notas registradas.'])
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Actividad</th>
                                <th>Tipo</th>
                                <th>Nota</th>
                                <th>Máximo</th>
                                <th>Porcentaje</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reportData['grades'] as $g)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $g['activity'] }}</td>
                                    <td><span class="badge bg-secondary">{{ $g['type'] }}</span></td>
                                    <td class="fw-bold fs-6 {{ $g['score'] !== null ? 'text-success' : 'text-muted' }}">
                                        {{ $g['score'] !== null ? number_format($g['score'], 2) : '—' }}
                                    </td>
                                    <td>{{ number_format($g['max_score'], 2) }}</td>
                                    <td>{{ $g['percentage'] !== null ? $g['percentage'] . '%' : '—' }}</td>
                                    <td><span class="badge bg-info text-dark">{{ $g['status'] }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@else
    @if (empty($reportData['studentsReport']))
        @include('components.empty-state', ['title' => 'Sin datos para mostrar', 'message' => 'Seleccione un paralelo válido con estudiantes matriculados.'])
    @else
        <div class="alert alert-info d-flex justify-content-between align-items-center mb-4">
            <div>
                <strong>Promedio Promedial del Paralelo:</strong> {{ $reportData['institutionalAverage'] }} / 10.00
            </div>
            <div>
                Estudiantes Evaluados: {{ count($reportData['studentsReport']) }}
            </div>
        </div>

        @foreach ($reportData['studentsReport'] as $sr)
            <div class="card al-card mb-3 shadow-sm">
                <div class="card-header al-card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark"><i class="bi bi-person me-1"></i> {{ $sr['student']->name }} (Código: {{ $sr['student']->institutional_code }})</span>
                    <span class="badge bg-success fs-6">Promedio: {{ $sr['average'] }} / 10.00</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Actividad</th>
                                    <th>Tipo</th>
                                    <th>Nota</th>
                                    <th>Máximo</th>
                                    <th>Porcentaje</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sr['grades'] as $g)
                                    <tr>
                                        <td class="fw-bold">{{ $g['activity'] }}</td>
                                        <td>{{ $g['type'] }}</td>
                                        <td class="fw-bold {{ $g['score'] !== null ? 'text-success' : 'text-muted' }}">
                                            {{ $g['score'] !== null ? number_format($g['score'], 2) : '—' }}
                                        </td>
                                        <td>{{ number_format($g['max_score'], 2) }}</td>
                                        <td>{{ $g['percentage'] !== null ? $g['percentage'] . '%' : '—' }}</td>
                                        <td><span class="badge bg-secondary">{{ $g['status'] }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endif
@endsection
