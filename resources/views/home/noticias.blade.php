@extends('layouts.app')

@section('title', 'Noticias - Colegio Santa María de Jesús')

@section('content')
<!-- Sección Noticias -->
<section id="noticias" class="news">
    <div class="container">
        <h2 class="section-title">Últimas Noticias</h2>
        <div class="news-grid">
            <div class="news-card">
                <div class="news-image">
                    <img src="https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3" alt="Noticia 1">
                </div>
                <div class="news-content">
                    <div class="news-date">15 de Agosto, 2023</div>
                    <h3 class="news-title">Inauguración del Nuevo Laboratorio de Ciencias</h3>
                    <p class="news-excerpt">Estrenamos moderno laboratorio equipado con tecnología de punta para el aprendizaje de ciencias.</p>
                    <a href="#" class="btn">Leer más</a>
                </div>
            </div>
            
            <div class="news-card">
                <div class="news-image">
                    <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?ixlib=rb-4.0.3" alt="Noticia 2">
                </div>
                <div class="news-content">
                    <div class="news-date">5 de Agosto, 2023</div>
                    <h3 class="news-title">Ganadores del Concurso de Matemáticas Regional</h3>
                    <p class="news-excerpt">Nuestros estudiantes obtuvieron los primeros puestos en el concurso de matemáticas intercolegial.</p>
                    <a href="#" class="btn">Leer más</a>
                </div>
            </div>
            
            <div class="news-card">
                <div class="news-image">
                    <img src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-4.0.3" alt="Noticia 3">
                </div>
                <div class="news-content">
                    <div class="news-date">28 de Julio, 2023</div>
                    <h3 class="news-title">Celebración de Fiestas Patrias</h3>
                    <p class="news-excerpt">Realizamos diversas actividades para conmemorar nuestra independencia patria con orgullo y patriotismo.</p>
                    <a href="#" class="btn">Leer más</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
