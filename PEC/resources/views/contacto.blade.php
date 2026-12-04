<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro de Participación y Auditoría PHP - EcoVerde CBTA 35</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f2;
            color: #1e293b;
        }
        .navbar-custom {
            background-color: #0f291e;
        }
        .banner-superior {
            background: linear-gradient(120deg, #0f291e 0%, #1e4d38 65%, #b45309 100%);
        }
        .nav-pills .nav-link {
            color: #1e4d38;
            font-weight: 700;
            border-radius: 12px;
            padding: 12px 20px;
            background-color: #e2e8f0;
            transition: all 0.2s ease;
        }
        .nav-pills .nav-link.active {
            background-color: #0f291e;
            color: #fbbf24;
            box-shadow: 0 4px 12px rgba(15, 41, 30, 0.25);
        }
        .tarjeta-bitacora {
            border-left: 5px solid #1e4d38;
            transition: transform 0.2s ease;
        }
        .tarjeta-bitacora:hover {
            transform: translateX(4px);
        }
        .badge-terracota {
            background-color: #fef3c7;
            color: #92400e;
            border: 1px solid #f59e0b;
        }
        .caja-php {
            background-color: #f8fafc;
            border: 1px dashed #94a3b8;
            border-radius: 10px;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- NAVEGACIÓN SUPERIOR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-extrabold d-flex align-items-center" href="{{ route('Inicio') }}">
                <span class="bg-warning text-dark rounded-3 px-2 py-1 me-2"><i class="bi bi-tree-fill"></i></span>
                <span>EcoVerde <span class="text-warning">CBTA 35</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuLaravel">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menuLaravel">
                <ul class="navbar-nav ms-auto gap-2">
                    <li class="nav-item"><a class="nav-link" href="{{ route('Inicio') }}">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('Contenido') }}">Contenido</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('Acercade') }}">Acerca de</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold text-warning" href="#">Participación y Acceso</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ENCABEZADO HORIZONTAL COMPACTO -->
    <header class="banner-superior text-white py-4 shadow-sm">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-warning text-dark fw-bold mb-2">COORDINACIÓN AGROPECUARIA Y AMBIENTAL</span>
                    <h1 class="h2 fw-extrabold mb-1">Centro de Atención, Adopción y Control de Usuarios</h1>
                    <p class="small text-light opacity-75 mb-0">
                        Gestiona solicitudes de adopción de árboles, acceso institucional y auditoría de botones PHP del CBTA No. 35 "Leona Vicario".
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="d-inline-block bg-dark bg-opacity-50 rounded-4 px-4 py-2 border border-secondary">
                        <small class="text-warning d-block fw-bold">TOTAL EN AUDITORÍA</small>
                        <span class="fs-4 fw-extrabold" id="contadorLateral">0 Movimientos</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- ESTRUCTURA PRINCIPAL: BARRA LATERAL IZQUIERDA + PANEL DE PESTAÑAS DERECHA -->
    <main class="container my-5">
        <div class="row g-4">

            <!-- COLUMNA IZQUIERDA: INFORMACIÓN DEL PLANTEL Y AUTORÍA -->
            <aside class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h2 class="h5 fw-bold text-dark mb-3">
                        <i class="bi bi-building-check text-warning me-2"></i>Módulo Ambiental CBTA 35
                    </h2>
                    <p class="small text-secondary mb-4">
                        Comunícate directamente con el área de prácticas agropecuarias y el vivero escolar para coordinar entregas de plántulas o servicio social.
                    </p>

                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="bg-success-subtle text-success p-2 rounded-3"><i class="bi bi-geo-alt-fill fs-5"></i></div>
                        <div>
                            <div class="fw-bold small">Ubicación del Vivero</div>
                            <div class="small text-muted">Sector Este, Parcela Experimental No. 2, CBTA 35 "Leona Vicario"</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="bg-warning-subtle text-warning-emphasis p-2 rounded-3"><i class="bi bi-clock-fill fs-5"></i></div>
                        <div>
                            <div class="fw-bold small">Horario de Entrega de Árboles</div>
                            <div class="small text-muted">Lunes a Viernes • 08:00 AM a 03:30 PM</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-primary-subtle text-primary p-2 rounded-3"><i class="bi bi-envelope-at-fill fs-5"></i></div>
                        <div>
                            <div class="fw-bold small">Correo de Coordinación</div>
                            <div class="small text-muted">ecoverde.vivero@cbta35.edu.mx</div>
                        </div>
                    </div>
                </div>

                <!-- TARJETA DE AUTORÍA -->
                <div class="card border-0 rounded-4 p-4 text-white" style="background-color: #0f291e;">
                    <small class="text-warning fw-bold text-uppercase">Desarrollo de Sistema</small>
                    <div class="h5 fw-bold mt-1 mb-2">Kevin Daniel Fuentes Valle</div>
                    <p class="small text-light opacity-75 mb-0">
                        Plataforma EcoVerde CBTA 35 • Control de Bitácora Escolar y Seguimiento Forestal en PHP / Laravel.
                    </p>
                </div>
            </aside>

            <!-- COLUMNA DERECHA: PANEL INTERACTIVO POR PESTAÑAS -->
            <section class="col-lg-8">
                <!-- Botones de Pestañas -->
                <ul class="nav nav-pills nav-fill gap-2 mb-4" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-adopcion-btn" data-bs-toggle="pill" data-bs-target="#tab-adopcion" type="button">
                            <i class="bi bi-tree me-1"></i> Adopción y Contacto
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-acceso-btn" data-bs-toggle="pill" data-bs-target="#tab-acceso" type="button">
                            <i class="bi bi-key-fill me-1"></i> Acceso Institucional
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-historial-btn" data-bs-toggle="pill" data-bs-target="#tab-historial" type="button">
                            <i class="bi bi-code-square me-1"></i> Historial y Botones PHP
                        </button>
                    </li>
                </ul>

                <!-- Contenido de las Pestañas -->
                <div class="tab-content" id="pills-tabContent">

                    <!-- PESTAÑA 1: ADOPCIÓN DE ÁRBOLES Y CONTACTO -->
                    <div class="tab-pane fade show active" id="tab-adopcion">
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                            <h3 class="h4 fw-bold mb-1">Solicitud de Adopción o Contacto Escolar</h3>
                            <p class="text-muted small mb-4">Al presionar el botón, se registrará en el historial el botón PHP utilizado y su función.</p>

                            <form id="formAdopcion">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">NOMBRE DEL SOLICITANTE</label>
                                        <input type="text" id="solicitanteNombre" class="form-control" placeholder="Nombre y apellidos" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">GRUPO O DEPARTAMENTO</label>
                                        <input type="text" id="solicitanteGrupo" class="form-control" placeholder="Ej. 3° B Técnico Agropecuario" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">TIPO DE TRÁMITE</label>
                                        <select id="solicitanteTramite" class="form-select">
                                            <option value="Adopción de 5 árboles para parcela">Adopción de 5 árboles para parcela</option>
                                            <option value="Inscripción a brigada de riego sabatino">Inscripción a brigada de riego sabatino</option>
                                            <option value="Donación de composta y herramientas">Donación de composta y herramientas</option>
                                            <option value="Consulta técnica sobre plagas">Consulta técnica sobre plagas</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">CORREO DE CONTACTO</label>
                                        <input type="email" id="solicitanteCorreo" class="form-control" placeholder="alumno@cbta35.edu.mx" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">OBSERVACIONES O ZONA DESTINO</label>
                                        <textarea class="form-control" rows="3" placeholder="Indica en qué área del plantel o comunidad se plantarán los ejemplares..." required></textarea>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                                            <i class="bi bi-check2-circle me-2"></i>Registrar Solicitud en Bitácora
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <div id="msgAdopcion" class="alert alert-success mt-4 d-none">
                                <i class="bi bi-check-circle-fill me-2"></i><strong>¡Solicitud registrada!</strong> Revisa la pestaña <em>Historial y Botones PHP</em> para ver el detalle técnico.
                            </div>
                        </div>
                    </div>

                    <!-- PESTAÑA 2: ACCESO INSTITUCIONAL -->
                    <div class="tab-pane fade" id="tab-acceso">
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                            <div class="row align-items-center mb-4">
                                <div class="col">
                                    <h3 class="h4 fw-bold mb-1">Control de Acceso Institucional</h3>
                                    <p class="text-muted small mb-0">Ingreso exclusivo para validación de bitácoras y administración del vivero.</p>
                                </div>
                                <div class="col-auto">
                                    <span class="badge badge-terracota px-3 py-2 fw-bold">*Solo personal autorizado</span>
                                </div>
                            </div>

                            <form id="formAccesoInstitucional">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">CLAVE RFC</label>
                                        <input type="text" id="accesoRfc" class="form-control form-control-lg" placeholder="Ej. FUVK080512ABC" maxlength="13" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">IDENTIFICADOR</label>
                                        <input type="text" id="accesoId" class="form-control form-control-lg" placeholder="Ej. ADMIN-35" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">CONTRASEÑA</label>
                                        <input type="password" class="form-control form-control-lg" placeholder="••••••••" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">NIVEL DE PERMISOS (ROL)</label>
                                        <select id="accesoRol" class="form-select form-select-lg">
                                            <option value="Administrador" selected>Administrador</option>
                                            <option value="Coordinación">Coordinación</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mt-4 d-flex gap-2">
                                        <button type="submit" class="btn btn-dark btn-lg flex-grow-1 fw-bold" style="background-color: #0f291e;">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>Validar Credenciales
                                        </button>
                                        <button type="button" id="btnAltaNueva" class="btn btn-outline-secondary btn-lg fw-semibold">
                                            Alta Nueva
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <div id="msgAcceso" class="alert alert-warning mt-4 d-none"></div>
                        </div>
                    </div>

                    <!-- PESTAÑA 3: HISTORIAL DE USUARIOS CON EXPLICACIÓN DE BOTONES PHP (SIN NOMBRES DE PROFES) -->
                    <div class="tab-pane fade" id="tab-historial">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h3 class="h4 fw-bold mb-0">Historial de Usuarios y Botones PHP Utilizados</h3>
                                    <small class="text-muted">Registro cronológico indicando cada botón PHP ejecutado y su función</small>
                                </div>
                                <button class="btn btn-sm btn-outline-danger" onclick="reiniciarBitacora()">
                                    <i class="bi bi-arrow-clockwise me-1"></i>Reiniciar Lista
                                </button>
                            </div>

                            <!-- Resumen de Botones PHP del Proyecto -->
                            <div class="alert alert-success border-0 rounded-4 p-3 mb-4 small">
                                <div class="fw-bold mb-2"><i class="bi bi-filetype-php fs-5 me-1"></i> Resumen de Botones PHP implementados en EcoVerde CBTA 35:</div>
                                <ul class="mb-0 ps-3">
                                    <li><strong>Botón "Guardar / Registrar Solicitud" (<code>method="POST"</code> + <code>INSERT INTO</code>):</strong> Envía los datos del formulario al servidor PHP para guardarlos permanentemente en la base de datos MySQL.</li>
                                    <li><strong>Botón "Validar Credenciales / Iniciar Sesión" (<code>SELECT</code> + <code>session_start()</code>):</strong> Consulta en PHP si el RFC, contraseña y rol existen en MySQL y crea una sesión segura para usuarios autorizados.</li>
                                    <li><strong>Botón "Navegación de Vistas" (<code>&lt;a href="&#123;&#123; route(...) &#125;&#125;"&gt;</code>):</strong> Conecta y carga las distintas vistas <code>.blade.php</code> (Inicio, Contenido, Acerca de y Contacto) mediante el enrutador PHP de Laravel.</li>
                                    <li><strong>Botón "Cerrar Sesión" (<code>session_destroy()</code>):</strong> Elimina los datos de la sesión activa en PHP y redirige al usuario a la portada principal por seguridad.</li>
                                </ul>
                            </div>

                            <!-- Filtros -->
                            <div class="row g-2 mb-4">
                                <div class="col-sm-7">
                                    <input type="text" id="buscarMovimiento" class="form-control" placeholder="Buscar por usuario, botón PHP o función...">
                                </div>
                                <div class="col-sm-5">
                                    <select id="filtrarCategoria" class="form-select">
                                        <option value="Todos">Todos los perfiles</option>
                                        <option value="Administrador">Administradores</option>
                                        <option value="Coordinación">Coordinación</option>
                                        <option value="Estudiante">Estudiantes / Brigadistas</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Contenedor de Tarjetas Cronológicas -->
                            <div id="listaBitacora" class="d-flex flex-column gap-3">
                                <!-- Se genera dinámicamente -->
                            </div>
                        </div>
                    </div>

                </div>
            </section>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="navbar-custom text-white py-3 mt-auto small">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span>CBTA No. 35 "Leona Vicario" • Todos los Derechos Reservados © 2026</span>
            <span>Desarrollado por: <strong class="text-warning">Kevin Daniel Fuentes Valle</strong></span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const bitacoraBase = [
            {
                usuario: "Kevin Daniel Fuentes Valle",
                detalle: "FUVK080512ABC • ID: ADMIN-01",
                perfil: "Administrador",
                actividad: "Apertura de campaña anual de adopción de especies nativas 2026",
                botonPhp: "Botón 'Guardar en Base de Datos' (submit + $_POST + INSERT INTO)",
                paraQueSirve: "Sirve para recibir los datos escritos en el formulario HTML mediante PHP y guardarlos de forma permanente en la tabla de MySQL.",
                fecha: "04/12/2026 • 07:10 AM",
                folio: "FOL-904"
            },
            {
                usuario: "Coordinación de Vivero Escolar CBTA 35",
                detalle: "ID: COORD-118 • Área Agropecuaria",
                perfil: "Coordinación",
                actividad: "Inicio de sesión en panel de validación del vivero",
                botonPhp: "Botón 'Validar Credenciales / Iniciar Sesión' (submit + session_start())",
                paraQueSirve: "Sirve para verificar en PHP y MySQL que las credenciales y el rol del usuario sean correctos y mantener su sesión activa.",
                fecha: "03/12/2026 • 01:15 PM",
                folio: "FOL-903"
            },
            {
                usuario: "Valeria Domínguez Soto (2° A Ofimática)",
                detalle: "valeria.dominguez@cbta35.edu.mx",
                perfil: "Estudiante",
                actividad: "Solicitud: Adopción de 5 árboles para parcela",
                botonPhp: "Botón 'Registrar Solicitud en Bitácora' (form action + mysqli_query)",
                paraQueSirve: "Sirve para procesar la solicitud del alumno en el servidor PHP y generar un nuevo registro automático en la bitácora escolar.",
                fecha: "02/12/2026 • 10:30 AM",
                folio: "FOL-902"
            },
            {
                usuario: "Carlos Mendoza Ruiz (4° A Agropecuario)",
                detalle: "carlos.mendoza@cbta35.edu.mx",
                perfil: "Estudiante",
                actividad: "Consulta de fichas forestales y salida segura del sistema",
                botonPhp: "Botones 'Navegación route()' y 'Cerrar Sesión' (session_destroy())",
                paraQueSirve: "El botón de ruta conecta entre las vistas .blade.php de Laravel, mientras que el botón salir destruye la sesión PHP por seguridad.",
                fecha: "01/12/2026 • 09:50 AM",
                folio: "FOL-901"
            }
        ];

        let movimientos = JSON.parse(localStorage.getItem('auditoria_php_cbta35_final')) || [...bitacoraBase];

        function badgePerfil(perfil) {
            if (perfil === 'Administrador') return 'bg-dark text-warning';
            if (perfil === 'Coordinación') return 'bg-success';
            return 'badge-terracota';
        }

        function fechaHoraHoy() {
            const f = new Date();
            return f.toLocaleDateString('es-MX', { day: '2-digit', month: '2-digit', year: 'numeric' }) +
                   ' • ' + f.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit' });
        }

        function dibujarBitacora() {
            const contenedor = document.getElementById('listaBitacora');
            const texto = document.getElementById('buscarMovimiento').value.toLowerCase();
            const cat = document.getElementById('filtrarCategoria').value;

            const resultado = movimientos.filter(m => {
                const okCat = (cat === 'Todos' || m.perfil === cat);
                const okTxt = (
                    m.usuario.toLowerCase().includes(texto) ||
                    m.detalle.toLowerCase().includes(texto) ||
                    m.actividad.toLowerCase().includes(texto) ||
                    m.botonPhp.toLowerCase().includes(texto) ||
                    m.paraQueSirve.toLowerCase().includes(texto)
                );
                return okCat && okTxt;
            });

            document.getElementById('contadorLateral').textContent = `${movimientos.length} Movimientos`;

            if (resultado.length === 0) {
                contenedor.innerHTML = `<div class="text-center text-muted py-4">No hay registros que coincidan con tu búsqueda.</div>`;
                return;
            }

            contenedor.innerHTML = resultado.map(m => `
                <div class="p-3 bg-light rounded-3 tarjeta-bitacora shadow-xs">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                        <div class="fw-bold text-dark">
                            ${m.usuario}
                            <span class="badge ${badgePerfil(m.perfil)} ms-2">${m.perfil}</span>
                        </div>
                        <span class="badge bg-white text-secondary border">${m.folio}</span>
                    </div>
                    <div class="small text-secondary mb-2"><strong>Acción:</strong> ${m.actividad}</div>
                    
                    <div class="caja-php p-2 mb-2 small">
                        <div class="text-success fw-bold">
                            <i class="bi bi-code-slash me-1"></i>Botón PHP utilizado: <span class="text-dark">${m.botonPhp}</span>
                        </div>
                        <div class="text-muted mt-1">
                            <i class="bi bi-info-circle-fill text-primary me-1"></i><strong>¿Para qué sirve?:</strong> ${m.paraQueSirve}
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between small text-muted">
                        <span><i class="bi bi-person-vcard me-1"></i>${m.detalle}</span>
                        <span><i class="bi bi-calendar-event me-1"></i>${m.fecha}</span>
                    </div>
                </div>
            `).join('');
        }

        function guardarCambios() {
            localStorage.setItem('auditoria_php_cbta35_final', JSON.stringify(movimientos));
            dibujarBitacora();
        }

        function reiniciarBitacora() {
            movimientos = [...bitacoraBase];
            guardarCambios();
        }

        // Formulario Adopción y Contacto
        document.getElementById('formAdopcion').addEventListener('submit', function(e) {
            e.preventDefault();
            const nombre = document.getElementById('solicitanteNombre').value.trim();
            const grupo = document.getElementById('solicitanteGrupo').value.trim();
            const tramite = document.getElementById('solicitanteTramite').value;
            const correo = document.getElementById('solicitanteCorreo').value.trim();

            movimientos.unshift({
                usuario: `${nombre} (${grupo})`,
                detalle: correo,
                perfil: "Estudiante",
                actividad: `Solicitud: ${tramite}`,
                botonPhp: "Botón 'Registrar Solicitud en Bitácora' (type='submit' + $_POST)",
                paraQueSirve: "Sirve para enviar los datos del formulario mediante el método POST hacia PHP y almacenarlos en la base de datos.",
                fecha: fechaHoraHoy(),
                folio: "FOL-" + Math.floor(905 + Math.random() * 90)
            });

            guardarCambios();
            document.getElementById('msgAdopcion').classList.remove('d-none');
            this.reset();
        });

        // Formulario Acceso Institucional
        document.getElementById('formAccesoInstitucional').addEventListener('submit', function(e) {
            e.preventDefault();
            const rfc = document.getElementById('accesoRfc').value.toUpperCase().trim();
            const id = document.getElementById('accesoId').value.toUpperCase().trim();
            const rol = document.getElementById('accesoRol').value;

            movimientos.unshift({
                usuario: `${rol} Institucional (${id})`,
                detalle: `${rfc} • ID: ${id}`,
                perfil: rol,
                actividad: "Inicio de sesión verificado en el módulo de auditoría",
                botonPhp: "Botón 'Validar Credenciales' (SELECT en MySQL + $_SESSION)",
                paraQueSirve: "Sirve para comprobar las credenciales en PHP, asignar permisos según el rol e iniciar una sesión segura.",
                fecha: fechaHoraHoy(),
                folio: "FOL-" + Math.floor(905 + Math.random() * 90)
            });

            guardarCambios();
            const alerta = document.getElementById('msgAcceso');
            alerta.classList.remove('d-none');
            alerta.innerHTML = `<i class="bi bi-shield-check me-1"></i> Sesión iniciada como <strong>${rol}</strong> (${rfc}). El botón PHP utilizado ya se registró en <em>Historial y Botones PHP</em>.`;
            this.reset();
        });

        // Botón Alta Nueva
        document.getElementById('btnAltaNueva').addEventListener('click', function() {
            movimientos.unshift({
                usuario: "Solicitud de Alta en Sistema",
                detalle: "CBTA 35 • Control Escolar",
                perfil: "Coordinación",
                actividad: "Consulta de requisitos para alta de nuevo usuario",
                botonPhp: "Botón 'Alta Nueva' (type='button' + evento de alerta)",
                paraQueSirve: "Sirve para mostrar instrucciones al usuario sin enviar todavía un formulario al servidor PHP.",
                fecha: fechaHoraHoy(),
                folio: "FOL-" + Math.floor(905 + Math.random() * 90)
            });
            guardarCambios();
            alert('Solicita tu clave de acceso en la Subdirección Académica del CBTA 35. Se registró el uso del botón en el historial.');
        });

        document.getElementById('buscarMovimiento').addEventListener('input', dibujarBitacora);
        document.getElementById('filtrarCategoria').addEventListener('change', dibujarBitacora);

        dibujarBitacora();
    </script>
</body>
</html>