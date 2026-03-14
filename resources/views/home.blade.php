<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DevNestPro - Soluciones Digitales</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <img src="{{ asset('images/logo.png') }}" alt="DevNestPro Logo" height="40" class="me-2">
                DevNestPro
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#sobre-nosotros">Sobre Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
                    
                    <li class="nav-item"><a class="nav-link" href="#proceso">Proceso</a></li>
                    <li class="nav-item"><a class="nav-link" href="#soluciones">Soluciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="container hero-container">
            <div class="row align-items-center justify-content-between">
                <div class="col-lg-7">
                    <span class="hero-eyebrow"><i class="fas fa-bolt me-2"></i>Desarrollo de Software Profesional</span>
                    <h1 class="hero-title">Hacemos crecer tu negocio con <span class="hero-highlight">soluciones digitales</span> inteligentes.</h1>
                    <p class="hero-desc">Desarrollamos sistemas web y soluciones tecnológicas que automatizan procesos, organizan información y mejoran la eficiencia de tu empresa.</p>
                    <div class="hero-actions">
                        <a href="#contacto" class="btn btn-hero-primary">Consulta Gratuita <i class="fas fa-arrow-right ms-2"></i></a>
                        <a href="#soluciones" class="btn btn-hero-outline">Ver Proyectos</a>
                    </div>
                    <div class="hero-stats">
                        
                        <div class="hero-stat-divider"></div>
                        <div class="hero-stat">
                            <span class="hero-stat-num">100%</span>
                            <span class="hero-stat-label">Código a medida</span>
                        </div>
                        <div class="hero-stat-divider"></div>
                        <div class="hero-stat">
                            <span class="hero-stat-num">24h</span>
                            <span class="hero-stat-label">Tiempo de respuesta</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-flex justify-content-center">
                    <div class="hero-card-float">
                        <div class="hero-card-item">
                            <i class="fas fa-code"></i>
                            <span>Desarrollo Web</span>
                        </div>
                        <div class="hero-card-item">
                            <i class="fas fa-cogs"></i>
                            <span>Automatización</span>
                        </div>
                        <div class="hero-card-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Seguridad</span>
                        </div>
                        <div class="hero-card-item">
                            <i class="fas fa-chart-line"></i>
                            <span>Escalabilidad</span>
                        </div>
                        <div class="hero-card-item">
                            <i class="fas fa-headset"></i>
                            <span>Soporte continuo</span>
                        </div>
                        <div class="hero-card-item">
                            <i class="fas fa-mobile-alt"></i>
                            <span>Responsive Design</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sobre Nosotros -->
    <section id="sobre-nosotros" class="section bg-light py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <h2 class="display-5 fw-bold mb-3">Sobre DevNestPro</h2>
                    <p class="lead text-muted">Transformamos ideas en soluciones digitales que impulsan el crecimiento de tu negocio.</p>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="p-4 bg-white shadow-sm rounded">
                        <h3 class="h4 mb-3">Nuestra Misión</h3>
                        <p class="mb-4">Somos una empresa dedicada al desarrollo de soluciones digitales innovadoras para negocios que buscan mejorar su organización, optimizar sus procesos y aprovechar al máximo la tecnología moderna.</p>
                        <p class="mb-0"><strong>Ubicación:</strong> Chetumal, Quintana Roo<br>
                        <em>Atendiendo negocios del sur de Quintana Roo y otras regiones de México.</em></p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="text-center p-3 bg-white shadow-sm rounded">
                                <i class="fas fa-code fa-2x text-primary mb-2"></i>
                                <h4 class="h6 mb-1">Tecnología Moderna</h4>
                                <p class="small text-muted">Frameworks actuales y mejores prácticas.</p>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="text-center p-3 bg-white shadow-sm rounded">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <h4 class="h6 mb-1">Enfoque Personalizado</h4>
                                <p class="small text-muted">Soluciones adaptadas a tus necesidades.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-white shadow-sm rounded">
                                <i class="fas fa-clock fa-2x text-primary mb-2"></i>
                                <h4 class="h6 mb-1">Entrega Rápida</h4>
                                <p class="small text-muted">Metodologías ágiles para resultados eficientes.</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 bg-white shadow-sm rounded">
                                <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                                <h4 class="h6 mb-1">Seguridad</h4>
                                <p class="small text-muted">Sistemas confiables y protegidos.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nuestros Servicios -->
    <section id="servicios" class="section">
        <div class="container">
            <h2 class="text-center mb-5">Nuestros Servicios</h2>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-code icon mb-3"></i>
                            <h5 class="card-title">
                                <button class="btn btn-link text-decoration-none p-0" data-bs-toggle="collapse" data-bs-target="#service1" aria-expanded="false" aria-controls="service1">
                                    Desarrollo de Software a Medida
                                </button>
                            </h5>
                            <p class="card-text">Creamos sistemas adaptados a las necesidades específicas de tu negocio.</p>
                            <div id="service1" class="collapse">
                                <p>El desarrollo de software a medida consiste en crear programas informáticos personalizados que se adaptan perfectamente a las necesidades específicas de tu negocio. A diferencia del software genérico, este se diseña desde cero para resolver problemas únicos, integrándose con tus procesos existentes y escalando según el crecimiento de tu empresa.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-globe icon mb-3"></i>
                            <h5 class="card-title">
                                <button class="btn btn-link text-decoration-none p-0" data-bs-toggle="collapse" data-bs-target="#service2" aria-expanded="false" aria-controls="service2">
                                    Desarrollo de Aplicaciones Web
                                </button>
                            </h5>
                            <p class="card-text">Sitios y sistemas web interactivos, rápidos y conectados con tu negocio.</p>
                            <div id="service2" class="collapse">
                                <p>Las aplicaciones web son programas que se ejecutan directamente en el navegador de internet, sin necesidad de instalar software adicional. Esto permite acceder a tus sistemas desde cualquier dispositivo con conexión a internet, facilitando el trabajo remoto y la colaboración en tiempo real.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-cogs icon mb-3"></i>
                            <h5 class="card-title">
                                <button class="btn btn-link text-decoration-none p-0" data-bs-toggle="collapse" data-bs-target="#service3" aria-expanded="false" aria-controls="service3">
                                    Automatización de Procesos
                                </button>
                            </h5>
                            <p class="card-text">Digitalizamos tareas manuales para mejorar la organización y la eficiencia del negocio.</p>
                            <div id="service3" class="collapse">
                                <p>La automatización de procesos implica el uso de tecnología para realizar tareas repetitivas de manera automática, reduciendo errores humanos, ahorrando tiempo y permitiendo que tu equipo se enfoque en actividades más estratégicas. Incluye desde simples workflows hasta sistemas complejos de inteligencia artificial.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-tools icon mb-3"></i>
                            <h5 class="card-title">
                                <button class="btn btn-link text-decoration-none p-0" data-bs-toggle="collapse" data-bs-target="#service4" aria-expanded="false" aria-controls="service4">
                                    Soporte y Mantenimiento
                                </button>
                            </h5>
                            <p class="card-text">Brindamos soporte y mejoras continuas para mantener tu sistema funcionando correctamente.</p>
                            <div id="service4" class="collapse">
                                <p>El soporte y mantenimiento garantiza que tus sistemas sigan funcionando correctamente después de su implementación. Incluye actualizaciones de seguridad, corrección de errores, mejoras de rendimiento y asistencia técnica continua para asegurar que tu inversión tecnológica se mantenga al día y segura.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ventajas -->
    
    <!-- Proceso de Trabajo -->
    <section id="proceso" class="section proceso-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="proceso-badge">¿Cómo trabajamos?</span>
                <h2 class="proceso-title mt-2">Proceso de Trabajo</h2>
                <p class="proceso-subtitle">Un método claro y estructurado para convertir tu idea en una solución real.</p>
            </div>
            <div class="proceso-steps">

                <div class="proceso-step">
                    <div class="proceso-icon-wrap">
                        <i class="fas fa-comments"></i>
                        <span class="proceso-num">01</span>
                    </div>
                    <div class="proceso-content">
                        <h5>Consulta e investigación</h5>
                        <p>Escuchamos y analizamos a fondo las necesidades, objetivos y contexto de tu negocio.</p>
                    </div>
                </div>

                <div class="proceso-connector"><i class="fas fa-chevron-right"></i></div>

                <div class="proceso-step">
                    <div class="proceso-icon-wrap">
                        <i class="fas fa-pencil-ruler"></i>
                        <span class="proceso-num">02</span>
                    </div>
                    <div class="proceso-content">
                        <h5>Planificación y diseño</h5>
                        <p>Creamos prototipos, arquitectura del sistema y el plan detallado del proyecto.</p>
                    </div>
                </div>

                <div class="proceso-connector"><i class="fas fa-chevron-right"></i></div>

                <div class="proceso-step">
                    <div class="proceso-icon-wrap">
                        <i class="fas fa-code"></i>
                        <span class="proceso-num">03</span>
                    </div>
                    <div class="proceso-content">
                        <h5>Desarrollo</h5>
                        <p>Programamos con tecnologías modernas, código limpio y buenas prácticas de ingeniería.</p>
                    </div>
                </div>

                <div class="proceso-connector"><i class="fas fa-chevron-right"></i></div>

                <div class="proceso-step">
                    <div class="proceso-icon-wrap">
                        <i class="fas fa-vial"></i>
                        <span class="proceso-num">04</span>
                    </div>
                    <div class="proceso-content">
                        <h5>Pruebas e implementación</h5>
                        <p>Validamos el funcionamiento y lanzamos el sistema garantizando calidad y estabilidad.</p>
                    </div>
                </div>

                <div class="proceso-connector"><i class="fas fa-chevron-right"></i></div>

                <div class="proceso-step">
                    <div class="proceso-icon-wrap">
                        <i class="fas fa-headset"></i>
                        <span class="proceso-num">05</span>
                    </div>
                    <div class="proceso-content">
                        <h5>Soporte y optimización</h5>
                        <p>Acompañamos el crecimiento de tu sistema con mantenimiento continuo y mejoras.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Soluciones Digitales -->
    <section id="soluciones" class="section bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Soluciones desarrolladas</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-clipboard-list icon mb-3"></i>
                            <h5 class="card-title">Sistema SIPRA</h5>
                            <a href="https://sipra.ingenieriasupb.com/carreras" class="btn btn-primary" target="_blank">Ver Sistema</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-ticket-alt icon mb-3"></i>
                            <h5 class="card-title">Sistema de Rifas</h5>
                            <a href="https://rifas.devnestpro.com/rifa/9" class="btn btn-primary" target="_blank">Ver Sistema</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card text-center h-100">
                        <div class="card-body">
                            <i class="fas fa-school icon mb-3"></i>
                            <h5 class="card-title">Sistema Escolar</h5>
                            <a href="https://escolar.devnestpro.com" class="btn btn-primary" target="_blank">Ver Sistema</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="section bg-light py-5">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <div class="p-4 bg-white shadow-sm rounded">
                        <h2 class="h3 mb-3">Contáctanos</h2>
                        <p class="text-muted mb-4">¿Listo para llevar tu negocio al siguiente nivel? Déjanos tus datos y te contactamos en menos de 24 horas.</p>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-primary"></i>Chetumal, Quintana Roo</li>
                            <li class="mb-2"><i class="fas fa-phone-alt me-2 text-primary"></i>(998) 851 5555</li>
                            <li class="mb-0"><i class="fas fa-envelope me-2 text-primary"></i><a href="mailto:support@devnestpro.com" class="text-decoration-none">support@devnestpro.com</a></li>
                        </ul>
                        <p class="small text-muted mb-0">También puedes escribirnos por WhatsApp o redes sociales.</p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="p-4 bg-white shadow-sm rounded">
                        <form>
                            <div class="mb-3">
                                <label for="contactName" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="contactName" placeholder="Tu nombre">
                            </div>
                            <div class="mb-3">
                                <label for="contactEmail" class="form-label">Correo</label>
                                <input type="email" class="form-control" id="contactEmail" placeholder="tu@correo.com">
                            </div>
                            <div class="mb-3">
                                <label for="contactMessage" class="form-label">Mensaje</label>
                                <textarea class="form-control" id="contactMessage" rows="4" placeholder="Cuéntanos sobre tu proyecto"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Enviar mensaje</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-5">

                <!-- Columna 1: Marca -->
                <div class="col-lg-4 col-md-6 footer-brand">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="{{ asset('images/logo.png') }}" alt="DevNestPro Logo" height="36">
                        <span class="footer-logo-name">DevNestPro</span>
                    </div>
                    <p class="footer-tagline mb-4">Transformamos ideas en soluciones digitales que impulsan el crecimiento de tu negocio.</p>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/profile.php?id=61583766557381" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.linkedin.com/in/xavier-hern%C3%A1ndez-759186398" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://wa.me/529988515555" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Columna 2: Servicios -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="footer-heading">Servicios</h6>
                    <ul class="footer-links">
                        <li><a href="#servicios">Desarrollo Web</a></li>
                        <li><a href="#servicios">Software a Medida</a></li>
                        <li><a href="#servicios">Automatización</a></li>
                        <li><a href="#servicios">Soporte Técnico</a></li>
                    </ul>
                </div>

                <!-- Columna 3: Navegación -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="footer-heading">Empresa</h6>
                    <ul class="footer-links">
                        <li><a href="#sobre-nosotros">Sobre Nosotros</a></li>
                        <li><a href="#proceso">Proceso de Trabajo</a></li>
                        <li><a href="#soluciones">Soluciones</a></li>
                        <li><a href="#contacto">Contacto</a></li>
                    </ul>
                </div>

                <!-- Columna 4: Contacto -->
                <div class="col-lg-4 col-md-6">
                    <h6 class="footer-heading">Contacto</h6>
                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Chetumal, Quintana Roo, México</span>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-phone-alt"></i>
                        <a href="tel:+529988515555">(998) 851 5555</a>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:support@devnestpro.com">support@devnestpro.com</a>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-user-tie"></i>
                        <span>Ing. Rosendo Xavier Chan Hernández</span>
                    </div>
                </div>

            </div>
        </div>

        <hr class="footer-divider">

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                        &copy; {{ date('Y') }} DevNestPro. Todos los derechos reservados.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <a href="#" class="me-3" data-bs-toggle="modal" data-bs-target="#modalTerminos">Términos de uso</a>
                        <a href="#" data-bs-toggle="modal" data-bs-target="#modalPrivacidad">Política de privacidad</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modal: Términos de Uso -->
    <div class="modal fade" id="modalTerminos" tabindex="-1" aria-labelledby="modalTerminosLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content modal-legal">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTerminosLabel"><i class="fas fa-file-contract me-2"></i>Términos de Uso</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">Última actualización: {{ date('d/m/Y') }}</p>

                    <h6>1. Aceptación de los términos</h6>
                    <p>Al acceder y utilizar los servicios de <strong>DevNestPro</strong>, usted acepta cumplir y quedar sujeto a los presentes Términos de Uso. Si no está de acuerdo con alguna de estas condiciones, le pedimos no utilizar nuestros servicios.</p>

                    <h6>2. Descripción del servicio</h6>
                    <p>DevNestPro ofrece servicios de desarrollo de software a medida, aplicaciones web, automatización de procesos y soporte técnico para empresas y negocios. Los términos específicos de cada proyecto se definen en el contrato de prestación de servicios correspondiente.</p>

                    <h6>3. Uso aceptable</h6>
                    <p>El cliente se compromete a utilizar los sistemas y soluciones desarrolladas por DevNestPro únicamente para fines lícitos y de acuerdo con la legislación mexicana vigente. Queda prohibido:</p>
                    <ul>
                        <li>Usar los sistemas para actividades ilegales, fraudulentas o que causen daño a terceros.</li>
                        <li>Intentar acceder sin autorización a sistemas, servidores o bases de datos relacionados.</li>
                        <li>Reproducir, redistribuir o comercializar el software desarrollado sin autorización expresa.</li>
                    </ul>

                    <h6>4. Propiedad intelectual</h6>
                    <p>Todo el código, diseño, documentación y materiales desarrollados por DevNestPro son propiedad intelectual de la empresa, salvo acuerdo escrito en contrario. Una vez liquidado el proyecto en su totalidad, los derechos de uso del sistema se transfieren al cliente según lo pactado en el contrato.</p>

                    <h6>5. Limitación de responsabilidad</h6>
                    <p>DevNestPro no se hace responsable de daños directos o indirectos derivados del mal uso de los sistemas entregados, interrupciones de servicio externas (hosting, internet, terceros), ni de pérdidas de datos ocasionadas por factores fuera de nuestro control.</p>

                    <h6>6. Modificaciones</h6>
                    <p>DevNestPro se reserva el derecho de modificar estos Términos de Uso en cualquier momento. Los cambios serán notificados a través de los canales oficiales de comunicación con el cliente.</p>

                    <h6>7. Ley aplicable</h6>
                    <p>Estos términos se rigen por las leyes de los Estados Unidos Mexicanos. Cualquier controversia será resuelta ante los tribunales competentes de la ciudad de Chetumal, Quintana Roo.</p>

                    <h6>8. Contacto</h6>
                    <p>Para cualquier duda relacionada con estos términos, puede contactarnos en <a href="mailto:support@devnestpro.com">support@devnestpro.com</a> .</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Política de Privacidad -->
    <div class="modal fade" id="modalPrivacidad" tabindex="-1" aria-labelledby="modalPrivacidadLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content modal-legal">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalPrivacidadLabel"><i class="fas fa-user-shield me-2"></i>Política de Privacidad</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">Última actualización: {{ date('d/m/Y') }}</p>

                    <h6>1. Responsable del tratamiento de datos</h6>
                    <p><strong>DevNestPro</strong>, representada por el Ing. Rosendo Xavier Chan Hernández, con domicilio en Chetumal, Quintana Roo, México, es responsable del tratamiento de sus datos personales.</p>

                    <h6>2. Datos que recopilamos</h6>
                    <p>A través de nuestro formulario de contacto y en el desarrollo de proyectos, podemos recopilar los siguientes datos:</p>
                    <ul>
                        <li>Nombre completo</li>
                        <li>Correo electrónico</li>
                        <li>Número de teléfono</li>
                        <li>Información sobre su negocio o proyecto</li>
                    </ul>

                    <h6>3. Finalidad del tratamiento</h6>
                    <p>Los datos recopilados se utilizan exclusivamente para:</p>
                    <ul>
                        <li>Responder a sus consultas y solicitudes de información.</li>
                        <li>Gestionar la relación contractual con el cliente.</li>
                        <li>Enviar comunicaciones relacionadas con el proyecto en curso.</li>
                        <li>Mejorar nuestros servicios y atención al cliente.</li>
                    </ul>

                    <h6>4. Compartición de datos</h6>
                    <p>DevNestPro <strong>no vende, alquila ni comparte</strong> sus datos personales con terceros, salvo obligación legal o cuando sea estrictamente necesario para la prestación del servicio contratado (por ejemplo, proveedores de hosting).</p>

                    <h6>5. Seguridad de los datos</h6>
                    <p>Implementamos medidas técnicas y organizativas para proteger sus datos contra accesos no autorizados, pérdida o destrucción. Sin embargo, ningún sistema es completamente infalible.</p>

                    <h6>6. Conservación de datos</h6>
                    <p>Sus datos se conservarán durante el tiempo necesario para cumplir con los fines descritos y de acuerdo con las obligaciones legales aplicables en México.</p>

                    <h6>7. Sus derechos (ARCO)</h6>
                    <p>Conforme a la Ley Federal de Protección de Datos Personales en Posesión de los Particulares, usted tiene derecho a:</p>
                    <ul>
                        <li><strong>Acceso:</strong> conocer qué datos tenemos sobre usted.</li>
                        <li><strong>Rectificación:</strong> corregir datos inexactos o incompletos.</li>
                        <li><strong>Cancelación:</strong> solicitar la eliminación de sus datos.</li>
                        <li><strong>Oposición:</strong> oponerse al uso de sus datos para ciertos fines.</li>
                    </ul>
                    <p>Para ejercer estos derechos, escríbanos a <a href="mailto:support@devnestpro.com">support@devnestpro.com</a>.</p>

                    <h6>8. Cookies</h6>
                    <p>Este sitio web puede utilizar cookies técnicas necesarias para su correcto funcionamiento. No utilizamos cookies de rastreo o publicidad de terceros sin su consentimiento.</p>

                    <h6>9. Cambios en esta política</h6>
                    <p>Nos reservamos el derecho de actualizar esta Política de Privacidad. Le notificaremos cualquier cambio importante a través de los canales de contacto disponibles.</p>

                    <h6>10. Contacto</h6>
                    <p>Para ejercer sus derechos o resolver dudas: <a href="mailto:support@devnestpro.com">support@devnestpro.com</a> .</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('#servicios .card').forEach(function(card) {
                const collapseEl = card.querySelector('.collapse');
                if (!collapseEl) return;

                const bsCollapse = new bootstrap.Collapse(collapseEl, { toggle: false });

                card.addEventListener('mouseenter', function () {
                    bsCollapse.show();
                });

                card.addEventListener('mouseleave', function () {
                    bsCollapse.hide();
                });
            });
        });
    </script>
</body>
</html>