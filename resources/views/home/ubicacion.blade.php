@extends('layouts.app')

@section('title', 'Ubicación - Colegio Santa María de Jesús')

@section('content')
<!-- Sección Ubicación -->
<section id="ubicacion" class="location">
    <div class="container">
        <h2 class="section-title">Nuestra Ubicación</h2>
        <div class="location-content">
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3900.603020166088!2d-76.9919499250195!3d-12.125668088090482!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9105b7eb2c12e2c3%3A0x4bae66C9185d074!2sSanta%20Anita%2C%20Lima!5e0!3m2!1ses!2spe!4v1690833396449!5m2!1ses!2spe" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <div class="address-info">
                <h3>Dirección</h3>
                <div class="address-item">
                    <div class="address-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>Mz K Lt 7 Asc. San Carlos – Distrito de Santa Anita, Lima</div>
                </div>
                
                <h3>Contacto</h3>
                <div class="address-item">
                    <div class="address-icon"><i class="fas fa-phone"></i></div>
                    <div>(01) 356-7890</div>
                </div>
                
                <div class="address-item">
                    <div class="address-icon"><i class="fas fa-envelope"></i></div>
                    <div>info@santamariadejesus.edu.pe</div>
                </div>
                
                <h3>Horario de Atención</h3>
                <div class="address-item">
                    <div class="address-icon"><i class="fas fa-clock"></i></div>
                    <div>Lunes a Viernes: 8:00 am - 4:00 pm<br>Sábados: 9:00 am - 12:00 pm</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
