@extends('layouts.app')

@section('title', 'Mis Asistencias - Colegio Santa María de Jesús')

@section('content')
<!-- Sección Asistencias del Alumno -->
<section id="alumno-asistencias" class="user-section">
    <div class="container">
        <h2 class="section-title">Mis Asistencias</h2>
        
        <div class="user-dashboard">
            <h3>Registro de Asistencias</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Observaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                        <tr>
                            <td>{{ $attendance->date->format('d/m/Y') }}</td>
                            <td>
                                <span class="status-badge status-{{ $attendance->status }}">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                            </td>
                            <td>{{ $attendance->observations ?? 'Sin observaciones' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3">No hay asistencias registradas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="user-dashboard">
            <h3>Resumen de Asistencias</h3>
            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Total de Días</h4>
                    <p class="stat-number">{{ $attendances->count() }}</p>
                </div>
                <div class="stat-card">
                    <h4>Presentes</h4>
                    <p class="stat-number">{{ $attendances->where('status', 'presente')->count() }}</p>
                </div>
                <div class="stat-card">
                    <h4>Ausencias</h4>
                    <p class="stat-number">{{ $attendances->where('status', 'ausente')->count() }}</p>
                </div>
                <div class="stat-card">
                    <h4>Tardanzas</h4>
                    <p class="stat-number">{{ $attendances->where('status', 'tardanza')->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.status-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
}

.status-presente {
    background-color: #d4edda;
    color: #155724;
}

.status-ausente {
    background-color: #f8d7da;
    color: #721c24;
}

.status-tardanza {
    background-color: #fff3cd;
    color: #856404;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.stat-card {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    border: 1px solid #dee2e6;
}

.stat-number {
    font-size: 2rem;
    font-weight: bold;
    color: #007bff;
    margin: 10px 0;
}
</style>
@endsection
