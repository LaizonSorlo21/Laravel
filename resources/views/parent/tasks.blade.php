@extends('layouts.app')

@section('title', 'Tareas y Actividades - Colegio Santa María de Jesús')

@section('content')
<!-- Sección Tareas del Hijo -->
<section id="padre-tareas" class="user-section">
    <div class="container">
        <h2 class="section-title">Tareas y Actividades</h2>
        
        <div class="user-dashboard">
            <h3>Tareas Pendientes</h3>
            <div class="tasks-grid">
                @forelse($tasks->where('status', 'pendiente') as $task)
                <div class="task-card task-pending">
                    <div class="task-header">
                        <h4>{{ $task->title }}</h4>
                        <span class="task-status status-pending">Pendiente</span>
                    </div>
                    <div class="task-content">
                        <p>{{ $task->description }}</p>
                        <div class="task-meta">
                            <small><i class="fas fa-calendar"></i> Fecha límite: {{ $task->due_date->format('d/m/Y') }}</small>
                        </div>
                    </div>
                    <div class="task-actions">
                        <a href="#" class="btn btn-primary">Ver Detalles</a>
                    </div>
                </div>
                @empty
                <div class="no-tasks">
                    <i class="fas fa-check-circle"></i>
                    <h4>No hay tareas pendientes</h4>
                    <p>¡Excelente! Tu hijo(a) está al día con todas las tareas.</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <div class="user-dashboard">
            <h3>Tareas Completadas</h3>
            <div class="tasks-grid">
                @forelse($tasks->where('status', 'completada') as $task)
                <div class="task-card task-completed">
                    <div class="task-header">
                        <h4>{{ $task->title }}</h4>
                        <span class="task-status status-completed">Completada</span>
                    </div>
                    <div class="task-content">
                        <p>{{ $task->description }}</p>
                        <div class="task-meta">
                            <small><i class="fas fa-calendar"></i> Completada: {{ $task->updated_at->format('d/m/Y') }}</small>
                        </div>
                    </div>
                </div>
                @empty
                <div class="no-tasks">
                    <i class="fas fa-clipboard-list"></i>
                    <h4>No hay tareas completadas</h4>
                    <p>Las tareas completadas aparecerán aquí.</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <div class="user-dashboard">
            <h3>Tareas Retrasadas</h3>
            <div class="tasks-grid">
                @forelse($tasks->where('status', 'retrasada') as $task)
                <div class="task-card task-overdue">
                    <div class="task-header">
                        <h4>{{ $task->title }}</h4>
                        <span class="task-status status-overdue">Retrasada</span>
                    </div>
                    <div class="task-content">
                        <p>{{ $task->description }}</p>
                        <div class="task-meta">
                            <small><i class="fas fa-exclamation-triangle"></i> Vencida: {{ $task->due_date->format('d/m/Y') }}</small>
                        </div>
                    </div>
                    <div class="task-actions">
                        <a href="#" class="btn btn-warning">Ver Detalles</a>
                    </div>
                </div>
                @empty
                <div class="no-tasks">
                    <i class="fas fa-thumbs-up"></i>
                    <h4>No hay tareas retrasadas</h4>
                    <p>¡Muy bien! No hay tareas vencidas.</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <div class="user-dashboard">
            <h3>Resumen de Tareas</h3>
            <div class="stats-grid">
                <div class="stat-card">
                    <h4>Total de Tareas</h4>
                    <p class="stat-number">{{ $tasks->count() }}</p>
                </div>
                <div class="stat-card">
                    <h4>Pendientes</h4>
                    <p class="stat-number">{{ $tasks->where('status', 'pendiente')->count() }}</p>
                </div>
                <div class="stat-card">
                    <h4>Completadas</h4>
                    <p class="stat-number">{{ $tasks->where('status', 'completada')->count() }}</p>
                </div>
                <div class="stat-card">
                    <h4>Retrasadas</h4>
                    <p class="stat-number">{{ $tasks->where('status', 'retrasada')->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.tasks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.task-card {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.task-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.task-pending {
    border-left: 4px solid #ffc107;
}

.task-completed {
    border-left: 4px solid #28a745;
}

.task-overdue {
    border-left: 4px solid #dc3545;
}

.task-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.task-header h4 {
    margin: 0;
    color: #333;
}

.task-status {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: bold;
}

.status-pending {
    background-color: #fff3cd;
    color: #856404;
}

.status-completed {
    background-color: #d4edda;
    color: #155724;
}

.status-overdue {
    background-color: #f8d7da;
    color: #721c24;
}

.task-content p {
    color: #666;
    margin-bottom: 15px;
}

.task-meta {
    font-size: 12px;
    color: #999;
    margin-bottom: 15px;
}

.task-meta i {
    margin-right: 5px;
}

.task-actions {
    text-align: right;
}

.btn {
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
    display: inline-block;
    font-size: 14px;
}

.btn-primary {
    background: #007bff;
    color: white;
}

.btn-warning {
    background: #ffc107;
    color: #212529;
}

.no-tasks {
    text-align: center;
    padding: 40px;
    color: #666;
    grid-column: 1 / -1;
}

.no-tasks i {
    font-size: 3rem;
    color: #ccc;
    margin-bottom: 20px;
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
