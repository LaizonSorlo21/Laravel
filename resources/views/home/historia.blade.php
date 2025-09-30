@extends('layouts.app')

@section('title', 'Historia - Colegio Santa María de Jesús')

@section('content')
<!-- Sección Historia -->
<section id="historia" class="history">
    <div class="container">
        <h2 class="section-title">Nuestra Historia</h2>
        <div class="history-content">
            <div class="history-text">
                <p>Fundado en 1985, el Colegio Santa María de Jesús ha sido por más de tres décadas un pilar en la formación académica y en valores de la comunidad de Santa Anita. Nuestra institución nació del sueño de un grupo de educadores visionarios que buscaban crear un espacio donde los estudiantes pudieran desarrollarse integralmente.</p>
                <p>Hoy, continuamos con esa tradición de excelencia, adaptándonos a los nuevos tiempos y tecnologías, pero manteniendo siempre nuestro compromiso con una educación de calidad centrada en el estudiante.</p>
            </div>
            <div class="history-image">
                <img src="https://images.unsplash.com/photo-1591123120675-1330b0f70ec8?ixlib=rb-4.0.3" alt="Historia del Colegio">
            </div>
        </div>
        
        <div class="mission-vision">
            <div class="mission">
                <h3>Misión</h3>
                <p>Formar personas íntegras, críticas y creativas, con sólidos valores cristianos y humanos, capaces de transformar la sociedad mediante una educación de calidad que promueve la excelencia académica, el liderazgo y el compromiso social.</p>
            </div>
            <div class="vision">
                <h3>Visión</h3>
                <p>Ser reconocidos como una institución educativa líder que ofrece una formación integral de calidad, innovadora e inclusiva, con proyección comunitaria y comprometida con el desarrollo sostenible.</p>
            </div>
            <div class="values">
                <h3>Valores</h3>
                <ul>
                    <li>Respeto y dignidad humana</li>
                    <li>Responsabilidad y disciplina</li>
                    <li>Solidaridad y justicia</li>
                    <li>Honestidad y transparencia</li>
                    <li>Excelencia académica</li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
