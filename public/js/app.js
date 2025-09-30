document.addEventListener('DOMContentLoaded', function() {
    // Año actual en el footer
    document.getElementById('current-year').textContent = new Date().getFullYear();
    
    // Menú móvil
    const mobileToggle = document.querySelector('.mobile-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    mobileToggle.addEventListener('click', function() {
        navMenu.classList.toggle('active');
        this.querySelector('i').classList.toggle('fa-bars');
        this.querySelector('i').classList.toggle('fa-times');
    });
    
    // Navegación suave
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (this.getAttribute('href') === '#') return;
            
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                window.scrollTo({
                    top: target.offsetTop - 70,
                    behavior: 'smooth'
                });
                
                // Cerrar menú móvil si está abierto
                if (navMenu.classList.contains('active')) {
                    navMenu.classList.remove('active');
                    mobileToggle.querySelector('i').classList.add('fa-bars');
                    mobileToggle.querySelector('i').classList.remove('fa-times');
                }
            }
        });
    });
    
    // Lógica para grados según nivel
    const levelSelect = document.getElementById('level');
    const gradeSelect = document.getElementById('grade');
    
    const gradesByLevel = {
        inicial: ['3 años', '4 años', '5 años'],
        primaria: ['1° grado', '2° grado', '3° grado', '4° grado', '5° grado', '6° grado'],
        secundaria: ['1° año', '2° año', '3° año', '4° año', '5° año']
    };
    
    levelSelect.addEventListener('change', function() {
        const selectedLevel = this.value;
        
        // Limpiar select de grados
        gradeSelect.innerHTML = '<option value="">Seleccione un grado</option>';
        
        if (selectedLevel && gradesByLevel[selectedLevel]) {
            // Agregar opciones según el nivel seleccionado
            gradesByLevel[selectedLevel].forEach(grade => {
                const option = document.createElement('option');
                option.value = grade;
                option.textContent = grade;
                gradeSelect.appendChild(option);
            });
        }
    });
    
    // Validación del formulario de matrícula
    const enrollmentForm = document.getElementById('enrollment-form');
    
    enrollmentForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validación básica
        let isValid = true;
        const inputs = this.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.style.borderColor = 'red';
            } else {
                input.style.borderColor = '#ddd';
            }
        });
        
        if (isValid) {
            // Simular envío exitoso
            alert('¡Gracias! Su inscripción fue registrada con éxito. Nos comunicaremos pronto con usted.');
            this.reset();
            gradeSelect.innerHTML = '<option value="">Seleccione un grado</option>';
        } else {
            alert('Por favor, complete todos los campos obligatorios.');
        }
    });
    
    // Mostrar secciones de usuarios según hash de URL
    function showUserSection() {
        // Ocultar todas las secciones de usuario primero
        document.querySelectorAll('.user-section').forEach(section => {
            section.classList.remove('active');
        });
        
        // Mostrar la sección correspondiente al hash
        const hash = window.location.hash;
        if (hash) {
            const targetSection = document.querySelector(hash);
            if (targetSection && targetSection.classList.contains('user-section')) {
                targetSection.classList.add('active');
                
                // Desplazarse a la sección
                setTimeout(() => {
                    window.scrollTo({
                        top: targetSection.offsetTop - 70,
                        behavior: 'smooth'
                    });
                }, 100);
            }
        }
    }

    // Validación del formulario de inscripción de docentes (Administrador)
    const teacherForm = document.getElementById('teacher-form');
        if (teacherForm) {
            teacherForm.addEventListener('submit', function(e) {
            e.preventDefault();
        
           let isValid = true;
          const inputs = this.querySelectorAll('input, select');
        
           inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.style.borderColor = 'red';
            } else {
                input.style.borderColor = '#ddd';
            }
        });
        
        if (isValid) {
            alert('Docente inscrito correctamente.');
            this.reset();
        } else {
            alert('Por favor, complete todos los campos.');
        }
    });
}

// ... (resto del código)
    
    // Ejecutar al cargar y cuando cambie el hash
    window.addEventListener('hashchange', showUserSection);
    showUserSection();
});