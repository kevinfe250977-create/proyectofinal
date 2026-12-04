<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca de - EcoVerde CBTA 35</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Open Sans', sans-serif; background-color: #f8f9fa; color: #212529; }
        h1, h2, h3, h4, .navbar-brand { font-family: 'Montserrat', sans-serif; }
        .bg-verde-oscuro { background-color: #1b4332 !important; }
        .text-verde-oscuro { color: #1b4332 !important; }
        .text-verde-claro { color: #74c69d !important; }
        .hero-acerca {
            background: linear-gradient(135deg, rgba(27, 67, 50, 0.92), rgba(45, 106, 79, 0.88)),
                        url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
        }
        .icono-caja { width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- BARRA DE NAVEGACIÓN LARAVEL -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-verde-oscuro sticky-top shadow">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="{{ route('Inicio') }}">
                <i class="bi bi-tree-fill text-warning me-2 fs-4"></i>
                <span>EcoVerde <span class="text-verde-claro">CBTA 35</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                    <li class="nav-item"><a class="nav-link" href="{{ route('Inicio') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('Contenido') }}">Contenido</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="{{ route('Acercade') }}">Acerca de</a></li>
                    <li class="nav-item ms-lg-2">
                        <a href="{{ route('Contacto') }}" class="btn btn-primary fw-semibold px-3">
                            <i class="bi bi-person-badge me-1"></i> Contacto / Iniciar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ENCABEZADO -->
    <header class="hero-acerca text-white py-5">
        <div class="container py-4 text-center">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">
                Centro de Bachillerato Tecnológico Agropecuario No. 35 "Leona Vicario"
            </span>
            <h1 class="display-5 fw-bold mb-3">ACERCA DEL PROYECTO ECOVERDE CBTA 35</h1>
            <p class="lead mx-auto text-light" style="max-width: 760px;">
                Plataforma web desarrollada para informar sobre la reforestación mundial y gestionar digitalmente las actividades ecológicas y áreas verdes de nuestro plantel.
            </p>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="container py-5">
        <!-- Contexto y Objetivo -->
        <div class="row g-4 mb-5 align-items-center">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=900&q=85" 
                     alt="Bosque frondoso en recuperación" class="img-fluid rounded-4 shadow">
            </div>
            <div class="col-lg-6">
                <span class="badge bg-success-subtle text-success-emphasis px-3 py-2 mb-2 fw-bold">PROPÓSITO INSTITUCIONAL</span>
                <h2 class="h3 fw-bold text-verde-oscuro mb-3">¿Por qué nace EcoVerde CBTA 35?</h2>
                <p class="text-secondary">
                    En el <strong>CBTA No. 35 "Leona Vicario"</strong>, como bachillerato técnico agropecuario, realizamos constantemente jornadas de siembra y cuidado de áreas verdes[cite: 1]. Anteriormente estos registros se llevaban en papel o de palabra, provocando pérdida de información[cite: 1].
                </p>
                <p class="text-secondary mb-4">
                    Con este sistema web, toda la comunidad escolar puede consultar estadísticas globales sobre reforestación, conocer las zonas reforestadas del plantel y mantener una bitácora digital permanente[cite: 1].
                </p>
                <div class="p-3 bg-white border-start border-4 border-success rounded-3 shadow-sm">
                    <div class="small text-muted">Autor y Desarrollador del Sistema:</div>
                    <div class="fw-bold text-verde-oscuro fs-5">Kevin Daniel Fuentes Valle</div>
                    <div class="small text-secondary">CBTA No. 35 "Leona Vicario" • Noviembre 2026[cite: 1]</div>
                </div>
            </div>
        </div>

        <!-- Objetivos y Metodología -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="icono-caja bg-success-subtle text-success mb-3">
                        <i class="bi bi-bullseye fs-3"></i>
                    </div>
                    <h3 class="h5 fw-bold text-verde-oscuro">Objetivo General</h3>
                    <p class="small text-secondary mb-0">
                        Desarrollar una aplicación web accesible y adaptable a celulares y computadoras para difundir información sobre reforestación mundial y registrar las siembras realizadas en el CBTA 35[cite: 1].
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="icono-caja bg-primary-subtle text-primary mb-3">
                        <i class="bi bi-kanban-fill fs-3"></i>
                    </div>
                    <h3 class="h5 fw-bold text-verde-oscuro">Metodología SCRUM</h3>
                    <p class="small text-secondary mb-0">
                        Construido de manera incremental en tres fases: <strong>Diseño</strong> (bocetos y estructura), <strong>Programación</strong> (lógica y formularios) y <strong>Pruebas</strong> en dispositivos móviles[cite: 1].
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                    <div class="icono-caja bg-warning-subtle text-warning-emphasis mb-3">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <h3 class="h5 fw-bold text-verde-oscuro">Impacto Comunitario</h3>
                    <p class="small text-secondary mb-0">
                        Vincula la formación tecnológica con las actividades agropecuarias del plantel, motivando a estudiantes y docentes a conservar nuestras áreas verdes[cite: 1].
                    </p>
                </div>
            </div>
        </div>

        <!-- Botones de navegación rápida -->
        <div class="text-center">
            <a href="{{ route('Contenido') }}" class="btn btn-success btn-lg fw-bold px-4 me-2">
                <i class="bi bi-book-half me-2"></i>Explorar Contenido Educativo
            </a>
            <a href="{{ route('Inicio') }}" class="btn btn-outline-success btn-lg px-4">
                Volver al Inicio
            </a>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-dark text-white py-4 mt-auto">
        <div class="container">
            <div class="row align-items-center gy-2">
                <div class="col-md-6 text-center text-md-start">
                    <div class="fw-bold">EcoVerde CBTA 35 • CBTA No. 35 "Leona Vicario"</div>
                    <small class="text-secondary">Todos los Derechos CBTA 35 © 2026</small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <span class="badge bg-success-subtle text-success-emphasis px-3 py-2">
                        Autor: <strong>Kevin Daniel Fuentes Valle</strong>[cite: 1]
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>