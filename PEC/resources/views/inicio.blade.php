<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - EcoVerde CBTA 35</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --verde-oscuro: #1b4332;
            --verde-medio: #2d6a4f;
            --verde-claro: #74c69d;
        }
        html { scroll-behavior: smooth; }
        body { font-family: 'Open Sans', sans-serif; color: #212529; background-color: #f8f9fa; }
        h1, h2, h3, h4, .navbar-brand { font-family: 'Montserrat', sans-serif; }
        .bg-verde-oscuro { background-color: var(--verde-oscuro) !important; }
        .text-verde-oscuro { color: var(--verde-oscuro) !important; }
        .text-verde-claro { color: var(--verde-claro) !important; }
        .btn-acceso { background-color: #2563eb; color: #fff; border: none; }
        .btn-acceso:hover { background-color: #1d4ed8; color: #fff; }
        .hero-section {
            background: linear-gradient(135deg, rgba(27, 67, 50, 0.94), rgba(45, 106, 79, 0.88)),
                        url('https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            min-height: 88vh;
        }
        .hero-img { height: 300px; width: 100%; object-fit: cover; }
        .icono-caja { width: 54px; height: 54px; border-radius: 14px; display: flex; align-items: center; justify-content: center; }
        .card-hover { transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 1rem 2rem rgba(0,0,0,0.12) !important; }
        .galeria-img { height: 195px; width: 100%; object-fit: cover; }
        .zona-mapa { cursor: pointer; transition: all 0.2s ease; }
        .zona-mapa:hover { stroke: #ffb703; stroke-width: 3px; opacity: 0.95; }
    </style>
</head>
<body>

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
                    <li class="nav-item"><a class="nav-link active" href="{{ route('Inicio') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="#reforestacion-mundial">Reforestación</a></li>
                    <li class="nav-item"><a class="nav-link" href="#proyecto-cbta35">CBTA35</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('Acercade') }}">Acerca de</a></li>
                    <li class="nav-item ms-lg-2">
                        <a href="{{ route('Contacto') }}" class="btn btn-acceso fw-semibold px-3">
                            <i class="bi bi-person-badge me-1"></i> Contacto / Iniciar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- BOCETO 1: LANDING PAGE -->
    <header id="inicio" class="hero-section text-white d-flex align-items-center">
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold">
                        CBTA No. 35 "Leona Vicario" • Plataforma Ambiental
                    </span>
                    <h1 class="display-4 fw-extrabold mb-3">
                        REFORESTACIÓN EN EL MUNDO Y CBTA 35
                    </h1>
                    <p class="lead mb-4 text-light">
                        Plataforma web de concientización y gestión ecológica diseñada para difundir información ambiental y registrar los árboles plantados en nuestro plantel agropecuario.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#proyecto-cbta35" class="btn btn-warning btn-lg fw-bold text-dark px-4 shadow-sm">
                            <i class="bi bi-tree me-1"></i> Proyecto CBTA 35
                        </a>
                        <a href="{{ route('Contacto') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-envelope-paper me-1"></i> Contacto y Acceso
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card border-0 shadow-lg overflow-hidden rounded-4">
                        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=900&q=85" 
                             alt="Reforestación escolar" class="hero-img">
                        <div class="card-footer bg-white text-dark py-3 px-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted d-block">Meta Escolar 2026</small>
                                    <strong class="text-success fs-4" id="contadorHero">1,240 Árboles Plantados</strong>
                                </div>
                                <i class="bi bi-award-fill text-warning fs-1"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DOS TARJETAS PRINCIPALES -->
            <div class="row g-4 mt-4">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow rounded-4 text-dark p-4 card-hover">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icono-caja bg-success-subtle text-success me-3">
                                <i class="bi bi-globe2 fs-3"></i>
                            </div>
                            <div>
                                <h3 class="h4 fw-bold mb-0">Reforestación Mundial</h3>
                                <small class="text-muted fw-bold">DATOS GLOBALES</small>
                            </div>
                        </div>
                        <p class="text-secondary mb-4">
                            Consulta estadísticas globales sobre el medio ambiente, recuperación de bosques y tendencias internacionales.
                        </p>
                        <div class="d-flex justify-content-around text-center bg-light rounded-3 p-3 mb-3">
                            <div><i class="bi bi-flower1 text-success fs-4"></i><div class="fw-bold small mt-1">Especies</div></div>
                            <div><i class="bi bi-globe-americas text-primary fs-4"></i><div class="fw-bold small mt-1">Continentes</div></div>
                            <div><i class="bi bi-graph-up-arrow text-warning fs-4"></i><div class="fw-bold small mt-1">Tendencias</div></div>
                        </div>
                        <a href="#reforestacion-mundial" class="btn btn-outline-success w-100 fw-bold mt-auto">
                            Ver Datos Globales <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow rounded-4 text-dark p-4 card-hover">
                        <div class="row g-3 align-items-center h-100">
                            <div class="col-sm-5">
                                <img src="https://images.unsplash.com/photo-1592150621744-aca64f48394a?auto=format&fit=crop&w=600&q=80" 
                                     alt="Vivero escolar" class="img-fluid rounded-3 w-100" style="height: 185px; object-fit: cover;">
                            </div>
                            <div class="col-sm-7 d-flex flex-column h-100">
                                <h3 class="h4 fw-bold">Proyecto CBTA 35</h3>
                                <p class="text-secondary small mb-3">
                                    Espacio digital del <strong>CBTA No. 35 "Leona Vicario"</strong> para registrar las siembras y actividades ecológicas de nuestra comunidad escolar.
                                </p>
                                <a href="#proyecto-cbta35" class="btn btn-success w-100 fw-bold mt-auto">
                                    Ir al Proyecto Local <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- BOCETO 2: REFORESTACIÓN MUNDIAL -->
    <section id="reforestacion-mundial" class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge bg-success px-3 py-2 mb-2">PANORAMA INTERNACIONAL</span>
                <h2 class="display-6 fw-bold text-verde-oscuro">DATOS GLOBALES DE REFORESTACIÓN</h2>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h3 class="h5 fw-bold text-verde-oscuro mb-4">
                    <i class="bi bi-bar-chart-line-fill text-success me-2"></i>TENDENCIAS ACTUALES
                </h3>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-white">
                            <h4 class="h6 fw-bold text-center mb-3">Millones de Hectáreas Reforestadas (2021 - 2026)</h4>
                            <canvas id="grafica1" height="190"></canvas>
                            <p class="small text-muted mt-3 mb-0">
                                <strong>Descripción:</strong> Crecimiento sostenido gracias a brigadas comunitarias y programas de restauración ecológica en planteles educativos.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-white">
                            <h4 class="h6 fw-bold text-center mb-3">Supervivencia Forestal por Región (%)</h4>
                            <canvas id="grafica2" height="190"></canvas>
                            <p class="small text-muted mt-3 mb-0">
                                <strong>Descripción:</strong> El cuidado técnico y el seguimiento digital elevan la supervivencia de los árboles jóvenes hasta un 86%.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mapa Mundial -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <h3 class="h5 fw-bold text-verde-oscuro mb-0">
                        <i class="bi bi-map-fill text-success me-2"></i>MAPA MUNDIAL DE PROYECTOS
                    </h3>
                    <div class="btn-group btn-group-sm mt-2 mt-sm-0">
                        <button type="button" class="btn btn-success" onclick="cambiarRegion('america')">América Latina</button>
                        <button type="button" class="btn btn-outline-success" onclick="cambiarRegion('africa')">África</button>
                        <button type="button" class="btn btn-outline-success" onclick="cambiarRegion('asia')">Asia y Oceanía</button>
                    </div>
                </div>
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <img src="https://images.unsplash.com/photo-1526778548025-fa2f459cd5c1?auto=format&fit=crop&w=1100&q=80" 
                             alt="Mapa mundial" class="img-fluid rounded-3 border w-100" style="max-height: 310px; object-fit: cover;">
                    </div>
                    <div class="col-lg-4">
                        <div class="p-4 bg-success-subtle rounded-4">
                            <h4 class="h5 fw-bold text-verde-oscuro" id="tituloRegion">América Latina y México</h4>
                            <p class="small text-dark mb-3" id="descRegion">
                                Restauración de bosques templados y selvas mediante viveros escolares y especies nativas como pino, encino y fresno.
                            </p>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i><strong id="dato1">4.8 millones de ha en recuperación</strong></li>
                                <li><i class="bi bi-check-circle-fill text-success me-2"></i><strong id="dato2">+1,200 planteles educativos activos</strong></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BOCETO 3: PROYECTO CBTA 35 -->
    <section id="proyecto-cbta35" class="py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="badge bg-warning text-dark px-3 py-2 mb-2 fw-bold">PROYECTO LOCAL</span>
                <h2 class="display-6 fw-bold text-verde-oscuro">CBTA 35 "LEONA VICARIO" - PROYECTO LOCAL</h2>
            </div>

            <!-- Nuestro Vivero -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 bg-light">
                <h3 class="h5 fw-bold text-verde-oscuro mb-4">
                    <i class="bi bi-flower2 text-success me-2"></i>NUESTRO VIVERO
                </h3>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-3">
                            <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=700&q=80" 
                                 alt="Germinación en vivero" class="galeria-img">
                            <div class="card-body">
                                <h5 class="h6 fw-bold mb-1">Germinación y Almácigos</h5>
                                <p class="small text-muted mb-0">Preparación de sustratos orgánicos y germinación controlada por alumnos agropecuarios.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-3">
                            <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=700&q=80" 
                                 alt="Cuidado y riego" class="galeria-img">
                            <div class="card-body">
                                <h5 class="h6 fw-bold mb-1">Cuidado y Aclimatación</h5>
                                <p class="small text-muted mb-0">Riego programado y monitoreo de crecimiento previo al trasplante definitivo.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-3">
                            <img src="https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=700&q=80" 
                                 alt="Árboles plantados" class="galeria-img">
                            <div class="card-body">
                                <h5 class="h6 fw-bold mb-1">Reforestación en Plantel</h5>
                                <p class="small text-muted mb-0">Especies nativas adaptadas al clima local: pino, cedro blanco, fresno y encino.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Croquis + Bitácora -->
            <div class="row g-4 mb-5">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <h3 class="h5 fw-bold text-verde-oscuro mb-3">
                            <i class="bi bi-geo-alt-fill text-success me-2"></i>ÁREAS REFORESTADAS
                        </h3>
                        <p class="small text-muted">Haz clic en cualquier zona verde del croquis del CBTA 35:</p>
                        <div class="border rounded-4 p-3 bg-light text-center">
                            <svg viewBox="0 0 500 320" class="w-100" style="max-height: 265px;">
                                <polygon points="60,40 430,25 470,260 320,295 45,250" fill="#e9ecef" stroke="#495057" stroke-width="3"/>
                                <rect x="175" y="125" width="140" height="65" rx="6" fill="#adb5bd" stroke="#495057" stroke-width="2"/>
                                <text x="245" y="162" text-anchor="middle" font-size="15" font-weight="bold" fill="#212529">CBTA 35</text>
                                
                                <polygon class="zona-mapa" points="80,60 190,55 180,105 75,105" fill="#2d6a4f"
                                         onclick="verZona('Zona Norte - Acceso Principal', '320 ejemplares de Fresno y Trueno plantados en el acceso frontal.')"/>
                                <text x="132" y="85" text-anchor="middle" font-size="11" fill="#fff" font-weight="bold" pointer-events="none">Zona Norte</text>

                                <polygon class="zona-mapa" points="325,50 420,45 435,140 335,135" fill="#40916c"
                                         onclick="verZona('Vivero Institucional', '450 plántulas en desarrollo de Pino y Cedro Blanco.')"/>
                                <text x="380" y="95" text-anchor="middle" font-size="11" fill="#fff" font-weight="bold" pointer-events="none">Vivero</text>

                                <polygon class="zona-mapa" points="70,150 155,150 150,235 65,230" fill="#52b788"
                                         onclick="verZona('Parcela Agropecuaria', '260 árboles frutales y cortinas rompevientos.')"/>
                                <text x="110" y="195" text-anchor="middle" font-size="11" fill="#fff" font-weight="bold" pointer-events="none">Parcela</text>

                                <polygon class="zona-mapa" points="210,210 435,205 445,250 315,280 205,260" fill="#1b4332"
                                         onclick="verZona('Zona Sur - Perímetro Deportivo', '210 ejemplares de Encino y Jacaranda.')"/>
                                <text x="325" y="245" text-anchor="middle" font-size="11" fill="#fff" font-weight="bold" pointer-events="none">Zona Sur</text>
                            </svg>
                        </div>
                        <div class="alert alert-success mt-3 mb-0">
                            <strong id="zonaTitulo">Zona Norte - Acceso Principal</strong>
                            <p class="small mb-0" id="zonaDesc">320 ejemplares de Fresno y Trueno plantados en el acceso frontal.</p>
                        </div>
                    </div>
                </div>

                <!-- Bitácora -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="h5 fw-bold text-verde-oscuro mb-0">
                                <i class="bi bi-journal-check text-success me-2"></i>BITÁCORA DE SIEMBRA
                            </h3>
                            <button class="btn btn-sm btn-success fw-bold" data-bs-toggle="modal" data-bs-target="#modalArbol">
                                <i class="bi bi-plus-circle me-1"></i>Registrar Árbol
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle small">
                                <thead class="table-success">
                                    <tr>
                                        <th>Especie</th>
                                        <th>Cant.</th>
                                        <th>Zona</th>
                                        <th>Responsable</th>
                                    </tr>
                                </thead>
                                <tbody id="tablaArboles">
                                    <tr>
                                        <td class="fw-semibold">Pino Moctezuma</td>
                                        <td><span class="badge bg-success">45</span></td>
                                        <td>Zona Norte</td>
                                        <td>4° A Agropecuario</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold">Cedro Blanco</td>
                                        <td><span class="badge bg-success">30</span></td>
                                        <td>Vivero Escolar</td>
                                        <td>CBTa No.35</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-semibold">Fresno</td>
                                        <td><span class="badge bg-success">25</span></td>
                                        <td>Parcela Oeste</td>
                                        <td>6° B Ofimática</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Únete a Nosotros -->
            <div class="card border-0 bg-verde-oscuro text-white rounded-4 p-5 text-center shadow">
                <div class="mx-auto" style="max-width: 680px;">
                    <h3 class="h3 fw-bold mb-3">ÚNETE A NOSOTROS</h3>
                    <p class="mb-4 text-light">
                        Únete a nuestras jornadas de siembra o ponte en contacto con la coordinación ecológica del <strong>CBTA No. 35 "Leona Vicario"</strong>.
                    </p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center gap-3">
                        <button class="btn btn-warning btn-lg fw-bold text-dark px-4" data-bs-toggle="modal" data-bs-target="#modalArbol">
                            <i class="bi bi-tree-fill me-2"></i>ÚNETE A LA ACCIÓN
                        </button>
                        <span class="fw-bold small opacity-75">O</span>
                        <a href="{{ route('Contacto') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-person-lines-fill me-2"></i>Ir a Contacto / Registro
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER CON AUTORÍA DE KEVIN DANIEL FUENTES VALLE -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6 text-center text-md-start">
                    <div class="fw-bold">EcoVerde CBTA 35 • Centro de Bachillerato Tecnológico Agropecuario No. 35 "Leona Vicario"</div>
                    <small class="text-secondary">Todos los Derechos CBTA 35 © 2026</small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <span class="badge bg-success-subtle text-success-emphasis px-3 py-2">
                        Autor del Proyecto: <strong>Kevin Daniel Fuentes Valle</strong>
                    </span>
                </div>
            </div>
        </div>
    </footer>

    <!-- MODAL REGISTRAR ÁRBOL -->
    <div class="modal fade" id="modalArbol" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold">Registrar Nueva Siembra - CBTA 35</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="formArbol">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Especie del Árbol</label>
                            <input type="text" id="especie" class="form-control" placeholder="Ej. Pino, Fresno, Cedro..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Cantidad</label>
                            <input type="number" id="cantidad" class="form-control" min="1" max="500" value="10" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Zona del Plantel</label>
                            <select id="zona" class="form-select">
                                <option value="Zona Norte">Zona Norte - Acceso Principal</option>
                                <option value="Vivero Escolar">Vivero Institucional</option>
                                <option value="Parcela Oeste">Parcela Agropecuaria</option>
                                <option value="Zona Sur">Zona Sur - Perímetro Deportivo</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alumno o Grupo Responsable</label>
                            <input type="text" id="responsable" class="form-control" placeholder="Nombre o grupo" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-success fw-bold">Guardar Registro</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('grafica1'), {
            type: 'line',
            data: {
                labels: ['2021', '2022', '2023', '2024', '2025', '2026'],
                datasets: [{ data: [4.2, 4.9, 5.6, 6.4, 7.3, 8.5], borderColor: '#2d6a4f', backgroundColor: 'rgba(45, 106, 79, 0.15)', tension: 0.35, fill: true }]
            },
            options: { responsive: true, plugins: { legend: { display: false } } }
        });

        new Chart(document.getElementById('grafica2'), {
            type: 'bar',
            data: {
                labels: ['América', 'Europa', 'Asia', 'África', 'Oceanía'],
                datasets: [{ data: [84, 88, 81, 74, 86], backgroundColor: ['#1b4332', '#2d6a4f', '#40916c', '#52b788', '#74c69d'], borderRadius: 6 }]
            },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, max: 100 } } }
        });

        const regiones = {
            america: { titulo: 'América Latina y México', desc: 'Restauración de bosques templados y selvas mediante viveros escolares y especies nativas.', d1: '4.8 millones de ha en recuperación', d2: '+1,200 planteles educativos activos' },
            africa: { titulo: 'África - Gran Muralla Verde', desc: 'Barrera forestal de 8,000 km para frenar la desertificación.', d1: '18 millones de ha restauradas', d2: '11 países participantes' },
            asia: { titulo: 'Asia y Oceanía', desc: 'Reforestación de manglares costeros y cuencas montañosas.', d1: '6.2 millones de ha reforestadas', d2: 'Reducción del 28% en erosión hídrica' }
        };

        function cambiarRegion(r) {
            document.getElementById('tituloRegion').textContent = regiones[r].titulo;
            document.getElementById('descRegion').textContent = regiones[r].desc;
            document.getElementById('dato1').textContent = regiones[r].d1;
            document.getElementById('dato2').textContent = regiones[r].d2;
        }

        function verZona(titulo, desc) {
            document.getElementById('zonaTitulo').textContent = titulo;
            document.getElementById('zonaDesc').textContent = desc;
        }

        let total = 1240;
        document.getElementById('formArbol').addEventListener('submit', function(e) {
            e.preventDefault();
            const especie = document.getElementById('especie').value;
            const cant = parseInt(document.getElementById('cantidad').value, 10);
            const zona = document.getElementById('zona').value;
            const resp = document.getElementById('responsable').value;

            const fila = `<tr>
                <td class="fw-semibold">${especie}</td>
                <td><span class="badge bg-success">${cant}</span></td>
                <td>${zona}</td>
                <td>${resp}</td>
            </tr>`;
            document.getElementById('tablaArboles').insertAdjacentHTML('afterbegin', fila);

            total += cant;
            document.getElementById('contadorHero').textContent = total.toLocaleString('es-MX') + ' Árboles Plantados';

            this.reset();
            bootstrap.Modal.getInstance(document.getElementById('modalArbol')).hide();
        });
    </script>
</body>
</html>