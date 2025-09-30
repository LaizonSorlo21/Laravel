@extends('layouts.app')

@section('title', 'Materiales de Clase - Colegio Santa María de Jesús')

@section('content')
<!-- Sección Materiales del Alumno -->
<section id="alumno-materiales" class="user-section">
    <div class="container">
        <h2 class="section-title">Materiales de Clase</h2>
        
        <div class="user-dashboard">
            <h3>Materiales Disponibles</h3>
            <div class="materials-grid">
                @forelse($materials as $material)
                <div class="material-card">
                    <div class="material-header">
                        <h4>{{ $material->title }}</h4>
                        <span class="material-grade">{{ $material->grade }}</span>
                    </div>
                    <div class="material-content">
                        <p>{{ $material->description }}</p>
                        <div class="material-meta">
                            <small>Subido: {{ $material->created_at->format('d/m/Y') }}</small>
                            <small>Por: {{ $material->teacher->name ?? 'Docente' }}</small>
                        </div>
                    </div>
                    <div class="material-actions">
                        @if($material->file_path)
                        <a href="{{ asset('storage/' . $material->file_path) }}" 
                           class="btn btn-primary" 
                           download>
                            <i class="fas fa-download"></i> Descargar
                        </a>
                        @else
                        <a href="#" class="btn btn-secondary">
                            <i class="fas fa-eye"></i> Ver más
                        </a>
                        @endif
                    </div>
                </div>
                @empty
                <div class="no-materials">
                    <i class="fas fa-book-open"></i>
                    <h4>No hay materiales disponibles</h4>
                    <p>Los docentes aún no han subido materiales para tu grado.</p>
                </div>
                @endforelse
            </div>
        </div>
        
        <div class="user-dashboard">
            <h3>Filtros</h3>
            <div class="filters">
                <select class="form-select" id="grade-filter">
                    <option value="">Todos los grados</option>
                    <option value="inicial">Inicial</option>
                    <option value="primaria">Primaria</option>
                    <option value="secundaria">Secundaria</option>
                </select>
                
                <input type="text" class="form-input" id="search-materials" placeholder="Buscar materiales...">
            </div>
        </div>
    </div>
</section>

<style>
.materials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.material-card {
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.material-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.material-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.material-header h4 {
    margin: 0;
    color: #333;
}

.material-grade {
    background: #007bff;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
}

.material-content p {
    color: #666;
    margin-bottom: 15px;
}

.material-meta {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    color: #999;
    margin-bottom: 15px;
}

.material-actions {
    text-align: right;
}

.btn-primary {
    background: #007bff;
    color: white;
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
    display: inline-block;
}

.btn-secondary {
    background: #6c757d;
    color: white;
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
    display: inline-block;
}

.no-materials {
    text-align: center;
    padding: 40px;
    color: #666;
}

.no-materials i {
    font-size: 3rem;
    color: #ccc;
    margin-bottom: 20px;
}

.filters {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.filters select,
.filters input {
    flex: 1;
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const gradeFilter = document.getElementById('grade-filter');
    const searchInput = document.getElementById('search-materials');
    const materialCards = document.querySelectorAll('.material-card');
    
    function filterMaterials() {
        const selectedGrade = gradeFilter.value.toLowerCase();
        const searchTerm = searchInput.value.toLowerCase();
        
        materialCards.forEach(card => {
            const grade = card.querySelector('.material-grade').textContent.toLowerCase();
            const title = card.querySelector('h4').textContent.toLowerCase();
            const description = card.querySelector('p').textContent.toLowerCase();
            
            const gradeMatch = !selectedGrade || grade.includes(selectedGrade);
            const searchMatch = !searchTerm || 
                title.includes(searchTerm) || 
                description.includes(searchTerm);
            
            if (gradeMatch && searchMatch) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    gradeFilter.addEventListener('change', filterMaterials);
    searchInput.addEventListener('input', filterMaterials);
});
</script>
@endsection
