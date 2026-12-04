<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contenido Ecológico - EcoVerde CBTA 35</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Open Sans', sans-serif; background-color: #f8f9fa; color: #212529; }
        h1, h2, h3, h4, .navbar-brand { font-family: 'Montserrat', sans-serif; }
        .bg-verde-oscuro { background-color: #1b4332 !important; }
        .text-verde-oscuro { color: #1b4332 !important; }
        .text-verde-claro { color: #74c69d !important; }
        .especie-img { height: 200px; width: 100%; object-fit: cover; }
        .card-hover { transition: transform 0.25s ease; }
        .card-hover:hover { transform: translateY(-5px); }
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
                    <li class="nav-item"><a class="nav-link active fw-bold" href="{{ route('Contenido') }}">Contenido</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('Acercade') }}">Acerca de</a></li>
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
    <header class="bg-verde-oscuro text-white py-5">
        <div class="container text-center">
            <span class="badge bg-warning text-dark px-3 py-2 mb-2 fw-bold">GUÍA AGROPECUARIA Y AMBIENTAL</span>
            <h1 class="display-5 fw-bold mb-2">CONTENIDO Y ESPECIES FORESTALES</h1>
            <p class="lead text-light mx-auto mb-0" style="max-width: 720px;">
                Conoce las principales especies cultivadas en el vivero del <strong>CBTA No. 35 "Leona Vicario"</strong> y los pasos técnicos para una reforestación exitosa.
            </p>
        </div>
    </header>

    <!-- CATÁLOGO DE ESPECIES DEL VIVERO -->
    <main class="container py-5">
        <h2 class="h4 fw-bold text-verde-oscuro mb-4">
            <i class="bi bi-tree-fill text-success me-2"></i>Especies Nativas de Nuestro Vivero
        </h2>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 card-hover">
                    <img src="https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?auto=format&fit=crop&w=700&q=80" 
                         alt="Pino Moctezuma" class="especie-img">
                    <div class="card-body p-4">
                        <span class="badge bg-success-subtle text-success-emphasis mb-2">Conífera Nativa</span>
                        <h3 class="h5 fw-bold">Pino Moctezuma</h3>
                        <p class="small text-secondary mb-3">
                            Especie de gran resistencia climática ideal para zonas altas y recuperación de suelos forestales. Captura altas cantidades de carbono.
                        </p>
                        <ul class="list-unstyled small text-muted mb-0">
                            <li><strong>Riego:</strong> Moderado en etapa juvenil</li>
                            <li><strong>Altura adulta:</strong> 20 a 30 metros</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 card-hover">
                    <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=700&q=80" 
                         alt="Fresno" class="especie-img">
                    <div class="card-body p-4">
                        <span class="badge bg-primary-subtle text-primary-emphasis mb-2">Sombra y Cortina</span>
                        <h3 class="h5 fw-bold">Fresno Mexicano</h3>
                        <p class="small text-secondary mb-3">
                            Árbol frondoso utilizado en perímetros escolares y áreas deportivas por su rápido crecimiento y capacidad para regular la temperatura.
                        </p>
                        <ul class="list-unstyled small text-muted mb-0">
                            <li><strong>Riego:</strong> Abundante los primeros 2 años</li>
                            <li><strong>Altura adulta:</strong> 15 a 25 metros</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 card-hover">
                    <img src="https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?auto=format&fit=crop&w=700&q=80" 
                         alt="Cedro Blanco" class="especie-img">
                    <div class="card-body p-4">
                        <span class="badge bg-warning-subtle text-warning-emphasis mb-2">Conservación</span>
                        <h3 class="h5 fw-bold">Cedro Blanco</h3>
                        <p class="small text-secondary mb-3">
                            Fundamental para cortinas rompevientos en parcelas agropecuarias y protección contra la erosión hídrica y eólica.
                        </p>
                        <ul class="list-unstyled small text-muted mb-0">
                            <li><strong>Riego:</strong> Bajo una vez establecido</li>
                            <li><strong>Altura adulta:</strong> 18 a 28 metros</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- PASOS TÉCNICOS DE REFORESTACIÓN -->
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <h2 class="h4 fw-bold text-verde-oscuro mb-4">
                <i class="bi bi-list-check text-success me-2"></i>Protocolo de Siembra en el CBTA 35
            </h2>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <span class="badge bg-success fs-6 mb-2">Paso 1</span>
                        <h4 class="h6 fw-bold">Preparación de Cepa</h4>
                        <p class="small text-muted mb-0">Excavación de 40 × 40 × 40 cm separando la tierra fértil superficial.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <span class="badge bg-success fs-6 mb-2">Paso 2</span>
                        <h4 class="h6 fw-bold">Trasplante Cuidadoso</h4>
                        <p class="small text-muted mb-0">Retirar la bolsa de vivero sin dañar el cepellón ni las raíces principales.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <span class="badge bg-success fs-6 mb-2">Paso 3</span>
                        <h4 class="h6 fw-bold">Cajete y Riego</h4>
                        <p class="small text-muted mb-0">Formar un borde circular para retener el agua y aplicar el primer riego profundo.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <span class="badge bg-success fs-6 mb-2">Paso 4</span>
                        <h4 class="h6 fw-bold">Registro Digital</h4>
                        <p class="small text-muted mb-0">Capturar la especie, zona y grupo responsable en EcoVerde CBTA 35.</p>
                    </div>
                </div>
            </div>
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