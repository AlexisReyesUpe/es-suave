<?php include 'includes/header.php'; ?>
<!-- Aquí termina la barra inferior de derechos del footer anterior -->
    </div>
</footer>

<!-- Llamamos al nuevo componente de widgets para que se renderice aquí -->
<?php include 'includes/widgets.php'; ?>

</body>
</html>

<!-- ==========================================
     1. HERO - PRESENTACIÓN DE MARCA
     ========================================== -->
<section class="min-h-[85vh] flex items-center bg-gradient-to-b from-white to-nuvilaCrema py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-12 items-center">
        <div class="space-y-6">
            <span class="text-nuvilaVerde font-bold uppercase tracking-widest text-base block animate-pulse">Suavizante Ecológico Local</span>
            <h1 class="font-serif text-5xl md:text-6xl text-nuvilaVerdeOscuro leading-tight font-semibold">
                Da el primer paso hacia un<br><span class="italic">lavado sustentable, seguro y consciente.</span>
            </h1>
            <p class="text-gray-800 text-xl leading-relaxed max-w-md font-medium">
                Tecnología verde que transforma tu ropa, sustentabilidad que protege nuestro planeta.
            </p>
            <div class="pt-4 flex gap-4">
                <a href="catalogo.php" class="bg-nuvilaVerde hover:bg-nuvilaVerdeOscuro text-white px-8 py-4 rounded-full font-bold transition-all duration-300 inline-block shadow-md hover:shadow-lg hover:-translate-y-0.5 text-base">
                    Ver Catálogo Comercial
                </a>
                <a href="#soluciones-infra" class="border-2 border-nuvilaVerde text-nuvilaVerdeOscuro hover:bg-nuvilaHueso px-6 py-4 rounded-full font-bold transition-all duration-300 inline-block text-base">
                    Conocer Soluciones
                </a>
            </div>
        </div>
        <div class="flex justify-center">
            <div class="bg-white p-5 rounded-3xl shadow-xl border border-nuvilaHueso max-w-sm w-full transition-transform duration-500 hover:scale-105">
                <div class="overflow-hidden rounded-2xl bg-nuvilaHueso/20">
                    <img src="assets/css/img/hero.jpeg" alt="Nuvila Refill 1.5L" class="w-full h-auto object-cover">
                </div>
                <div class="pt-4 pb-2 text-center">
                    <div class="flex justify-center items-center gap-1.5 text-nuvilaVerde font-serif font-bold text-xl">
                        <i class="fa-solid fa-leaf"></i> Nuvila Refill
                    </div>
                    <p class="text-sm text-gray-700 mt-1.5 tracking-wide uppercase font-bold">Empaque Eco-Sustentable 1.5L</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     2. EJECUCIÓN CON IMAGEN DE PLANTA FÍSICA
     ========================================== -->
<section class="py-20 bg-white border-t border-b border-nuvilaHueso">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid md:grid-cols-2 gap-12 items-center">
        <!-- Imagen de la Fachada/Punto de Venta Real -->
        <div class="rounded-3xl overflow-hidden shadow-lg border border-nuvilaHueso">
            <img src="assets/css/img/puntoventa.jpeg" alt="Planta Piloto Nuvila" class="w-full h-80 object-cover hover:scale-105 transition duration-500">
        </div>
        
        <div class="space-y-6">
            <h2 class="font-serif text-4xl text-nuvilaVerdeOscuro font-bold">Ejecución</h2>
            <div class="w-16 h-1 bg-nuvilaVerde"></div>
            <p class="text-sm text-nuvilaVerde font-bold uppercase tracking-wider">Infraestructura y Áreas Técnicas de Trabajo</p>
            <p class="text-base text-gray-800 leading-relaxed font-normal">
                Nuestra organización realiza la manufactura, adaptaciones e instalaciones del sistema de abasto como si fueran artistas y además bajo estricta norma ambiental. Al concluir el proyecto, el cliente se convierte en un miembro activo de la comunidad <strong class="text-nuvilaVerdeOscuro font-bold">Nuvila Responsable</strong> y recibe un manual de uso y operation de los contenedores, así como la debida capacitación familiar para optimizar el rendimiento de la fórmula vegetal.
            </p>
        </div>
    </div>
</section>

<!-- ==========================================
     3. SOLUCIONES DE INFRAESTRUCTURA (LOGÍSTICA INTERNA Y PRODUCCIÓN)
     ========================================== -->
<section id="soluciones-infra" class="py-20 bg-nuvilaCrema/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center space-y-3">
            <h2 class="font-serif text-4xl text-nuvilaVerdeOscuro font-bold">Soluciones de Infraestructura</h2>
            <p class="text-nuvilaVerde text-sm uppercase tracking-wider font-bold">Adaptaciones físicas para mayor seguridad y cero desperdicios</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Tarjeta 1: Almacenamiento en Zonas -->
            <div class="bg-white rounded-3xl border border-nuvilaHueso shadow-sm overflow-hidden flex flex-col justify-between transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                <div class="h-44 overflow-hidden bg-gray-100">
                    <img src="assets/css/img/logistica.jpeg" alt="Almacén QR Nuvila" class="w-full h-full object-cover">
                </div>
                <div class="p-6 space-y-4">
                    <h3 class="font-serif text-xl text-nuvilaVerdeOscuro font-bold">Distribución en 4 Zonas</h3>
                    <p class="text-sm text-gray-700 leading-relaxed">El espacio de almacenamiento se divide físicamente de forma milimétrica según los requerimientos químicos y logísticos de cada insumo natural:</p>
                    <ul class="text-sm text-gray-800 space-y-2 list-disc list-inside font-medium">
                        <li><strong class="text-nuvilaVerdeOscuro">Zona 1:</strong> Aceites esenciales controlados.</li>
                        <li><strong class="text-nuvilaVerdeOscuro">Zona 2:</strong> Ingredientes base y ácidos.</li>
                        <li><strong class="text-nuvilaVerdeOscuro">Zona 3:</strong> Envases y tapas herméticas.</li>
                        <li><strong class="text-nuvilaVerdeOscuro">Zona 4:</strong> Stock de producto terminado.</li>
                    </ul>
                </div>
            </div>

            <!-- Tarjeta 2: Manufactura Limpia -->
            <div class="bg-white rounded-3xl border border-nuvilaHueso shadow-sm overflow-hidden flex flex-col justify-between transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                <div class="h-44 overflow-hidden bg-gray-100">
                    <img src="assets/css/img/produccion.jpeg" alt="Línea de producción Nuvila" class="w-full h-full object-cover">
                </div>
                <div class="p-6 space-y-4">
                    <h3 class="font-serif text-xl text-nuvilaVerdeOscuro font-bold">Manufactura en Frío</h3>
                    <p class="text-sm text-gray-700 leading-relaxed">Instalación y diseño de una línea operativa a temperatura ambiente que elimina mermas térmicas y disminuye drásticamente el consumo de energía eléctrica:</p>
                    <ul class="text-sm text-gray-800 space-y-2 list-disc list-inside font-medium">
                        <li>Mezclado semi-mecanizado en HDPE.</li>
                        <li>Cero emisiones de carbono en planta.</li>
                        <li>Limpieza profunda con biodegradables.</li>
                    </ul>
                </div>
            </div>

            <!-- Tarjeta 3: Ensamblaje Manual Hermético -->
            <div class="bg-white rounded-3xl border border-nuvilaHueso shadow-sm overflow-hidden flex flex-col justify-between transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                <div class="h-44 overflow-hidden bg-gray-100">
                    <img src="assets/css/img/externa.jpeg" alt="Distribución y Despacho Nuvila" class="w-full h-full object-cover">
                </div>
                <div class="p-6 space-y-4">
                    <h3 class="font-serif text-xl text-nuvilaVerdeOscuro font-bold">Embalaje y Envase Seguro</h3>
                    <p class="text-sm text-gray-700 leading-relaxed">Traslado exacto mediante dosificadores manuales de palanca hacia botellas premium reciclables, garantizando hermeticidad total:</p>
                    <ul class="text-sm text-gray-800 space-y-2 list-disc list-inside font-medium">
                        <li>Llenado exacto con jarras graduadas.</li>
                        <li>Colocación manual hermética de tapas.</li>
                        <li>Cajas de cartón reciclado en estantes.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     4. SOLUCIONES TECNOLÓGICAS (MARKETING Y POSTVENTA DIGITAL)
     ========================================== -->
<section id="soluciones-eco" class="py-20 bg-white border-t border-b border-nuvilaHueso">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center space-y-3">
            <h2 class="font-serif text-3xl md:text-4xl text-nuvilaVerdeOscuro font-bold">Soluciones Tecnológicas</h2>
            <p class="text-nuvilaVerde text-sm uppercase tracking-wider font-bold">Innovación digital para autonomía, trazabilidad y control</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Tecnología 1: App Móvil de Almacén -->
            <div class="bg-nuvilaCrema/40 p-8 rounded-3xl border border-nuvilaHueso flex flex-col justify-between transition-all duration-300 hover:bg-nuvilaCrema/70 shadow-sm">
                <div class="space-y-3">
                    <div class="text-nuvilaVerde text-2xl"><i class="fa-solid fa-mobile-screen-button"></i></div>
                    <h3 class="font-serif text-xl text-nuvilaVerdeOscuro font-bold">Automatización de Inventarios</h3>
                    <p class="text-sm text-gray-800 leading-relaxed font-normal">Implementación de una aplicación móvil corporativa para registrar las entradas y salidas del almacén, asegurando la rotación óptima de ingredientes vegetales.</p>
                    <div class="pt-2">
                        <span class="inline-block bg-white text-nuvilaVerde text-xs px-3 py-1 rounded-full font-bold border border-nuvilaHueso">Eliminación completa de mermas</span>
                    </div>
                </div>
            </div>

            <!-- Tecnología 2: Canales de Venta Digitales -->
            <div class="bg-nuvilaCrema/40 rounded-3xl border border-nuvilaHueso overflow-hidden flex flex-col justify-between transition-all duration-300 hover:shadow-md shadow-sm">
                <div class="h-40 overflow-hidden bg-gray-100">
                    <img src="assets/css/img/marketingventas.jpeg" alt="Canales digitales de venta Nuvila" class="w-full h-full object-cover">
                </div>
                <div class="p-6 space-y-3">
                    <h3 class="font-serif text-xl text-nuvilaVerdeOscuro font-bold">Estrategia Omnicanal</h3>
                    <p class="text-sm text-gray-800 leading-relaxed font-normal">Integración de pasarelas informativas y catálogos en TikTok Shop, Amazon Logistics, Mercado Libre y Facebook para levantar pedidos de manera digital.</p>
                    <span class="inline-block bg-white text-nuvilaVerde text-xs px-3 py-1 rounded-full font-bold border border-nuvilaHueso">Venta Virtual sin Renta Física</span>
                </div>
            </div>

            <!-- Tecnología 3: Soporte Postventa -->
            <div class="bg-nuvilaCrema/40 rounded-3xl border border-nuvilaHueso overflow-hidden flex flex-col justify-between transition-all duration-300 hover:shadow-md shadow-sm">
                <div class="h-40 overflow-hidden bg-gray-100">
                    <img src="assets/css/img/postventa.jpeg" alt="Soporte y Atención al Cliente Nuvila" class="w-full h-full object-cover">
                </div>
                <div class="p-6 space-y-3">
                    <h3 class="font-serif text-xl text-nuvilaVerdeOscuro font-bold">Soporte Postventa Continuo</h3>
                    <p class="text-sm text-gray-800 leading-relaxed font-normal">Sistemas informáticos y WhatsApp Business integrados para resolver dudas de rendimiento, garantías exprés y educar al consumidor sobre fórmulas biodegradables.</p>
                    <span class="inline-block bg-white text-nuvilaVerde text-xs px-3 py-1 rounded-full font-bold border border-nuvilaHueso">Atención automatizada 24/7</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     5. OBJETIVOS E IMPACTO SOCIAL / AMBIENTAL
     ========================================== -->
<section class="py-20 bg-nuvilaCrema/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center space-y-3">
            <h2 class="font-serif text-4xl text-nuvilaVerdeOscuro font-bold">Objetivos</h2>
            <p class="text-nuvilaVerde text-sm uppercase tracking-wider font-bold">Nuestra misión y visión de impacto ecológico regional</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Objetivo 1: Promover la Innovación -->
            <div class="bg-white p-8 rounded-3xl border border-nuvilaHueso shadow-sm flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                <div class="space-y-4">
                    <h4 class="font-serif text-xl text-nuvilaVerdeOscuro font-bold flex items-center gap-2.5">
                        <span class="w-3 h-3 bg-nuvilaVerde rounded-full"></span> Promover la Innovación
                    </h4>
                    <p class="text-sm text-gray-800 leading-relaxed">Impulsar la investigación continua y el desarrollo de nuevas fórmulas biodegradables de base vegetal adaptadas a las exigencias dermatológicas del consumidor actual.</p>
                    <div class="pt-3 text-xs text-gray-700 space-y-1.5 border-t border-gray-100 font-medium">
                        <p><i class="fa-solid fa-check text-nuvilaVerde mr-1.5 font-bold"></i> Optimización de insumos limpios.</p>
                        <p><i class="fa-solid fa-check text-nuvilaVerde mr-1.5 font-bold"></i> Alianzas con proveedores certificados.</p>
                    </div>
                </div>
            </div>

            <!-- Objetivo 2: Reducir Riesgos -->
            <div class="bg-white p-8 rounded-3xl border border-nuvilaHueso shadow-sm flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                <div class="space-y-4">
                    <h4 class="font-serif text-xl text-nuvilaVerdeOscuro font-bold flex items-center gap-2.5">
                        <span class="w-3 h-3 bg-nuvilaVerde rounded-full"></span> Reducir Riesgos e Impacto
                    </h4>
                    <p class="text-sm text-gray-800 leading-relaxed">Reducir drásticamente la contaminación de mantos acuíferos eliminando fosfatos y químicos pesados, mitigando las afecciones y alergias en pieles sensibles.</p>
                    <div class="pt-3 text-xs text-gray-700 space-y-1.5 border-t border-gray-100 font-medium">
                        <p><i class="fa-solid fa-check text-nuvilaVerde mr-1.5 font-bold"></i> Fórmulas dermatológicamente suaves.</p>
                        <p><i class="fa-solid fa-check text-nuvilaVerde mr-1.5 font-bold"></i> Eliminación de mermas e impactos.</p>
                    </div>
                </div>
            </div>

            <!-- Objetivo 3: Impacto Social -->
            <div class="bg-white p-8 rounded-3xl border border-nuvilaHueso shadow-sm flex flex-col justify-between transition-all duration-300 hover:shadow-md">
                <div class="space-y-4">
                    <h4 class="font-serif text-xl text-nuvilaVerdeOscuro font-bold flex items-center gap-2.5">
                        <span class="w-3 h-3 bg-nuvilaVerde rounded-full"></span> Impacto Social y Local
                    </h4>
                    <p class="text-sm text-gray-800 leading-relaxed">Colaborar activamente con la comunidad universitaria, comercios ecológicos y bazares locales de Morelos para incentivar hábitos de consumo responsables.</p>
                    <div class="pt-3 text-xs text-gray-700 space-y-1.5 border-t border-gray-100 font-medium">
                        <p><i class="fa-solid fa-check text-nuvilaVerde mr-1.5 font-bold"></i> Trabajo con distribuidores locales.</p>
                        <p><i class="fa-solid fa-check text-nuvilaVerde mr-1.5 font-bold"></i> Programas de concientización refill.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================
     6. NUESTRO ENTORNO (BLOQUE INTEGRADO AL INDEX)
     ========================================== -->
<section id="entorno" class="py-20 bg-white border-t border-nuvilaHueso">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
        
        <div class="text-center space-y-2">
            <span class="text-nuvilaVerde font-bold uppercase tracking-widest text-base block animate-pulse">Análisis de Mercado Corporativo</span>
            <h2 class="font-serif text-4xl text-nuvilaVerdeOscuro font-bold">Nuestro Entorno</h2>
            <div class="w-16 h-1 bg-nuvilaVerde mx-auto mt-2"></div>
            <p class="text-gray-800 text-base font-medium pt-3">Estudio integral del ecosistema interno, competitivo y macroambiental que rodea a Nuvila en el estado de Morelos.</p>
        </div>

        <!-- SUBAPARTADO: NUESTRA EMPRESA -->
        <div class="grid md:grid-cols-3 gap-8 items-center bg-nuvilaCrema/20 p-8 rounded-3xl border border-nuvilaHueso">
            <div class="md:col-span-2 space-y-4">
                <h3 class="font-serif text-2xl text-nuvilaVerdeOscuro font-bold flex items-center gap-2">
                    <i class="fa-solid fa-building text-nuvilaVerde"></i> Nuestra Empresa
                </h3>
                <p class="text-base text-gray-800 leading-relaxed">
                    Nuvila es nuestro emprendimiento dedicado a la elaboración y comercialización de suavizante ecológico para ropa. Como empresa emergente, contamos con la gran ventaja de adaptarnos rápidamente a las tendencias cambiantes del mercado y a las necesidades específicas de nuestros clientes. Sin embargo, al ser una marca nueva, también enfrentamos desafíos corporativos críticos como el posicionamiento de marca, la obtención de recursos financieros iniciales y la fuerte competencia contra monopolios consolidados.
                </p>
            </div>
            <div class="rounded-2xl overflow-hidden shadow-md border border-nuvilaHueso">
                <img src="assets/css/img/entorno.jpeg" alt="Análisis de Entorno" class="w-full h-48 object-cover">
            </div>
        </div>

        <!-- SUBAPARTADO: MICROENTORNO -->
        <div class="space-y-4">
            <h3 class="font-serif text-2xl text-nuvilaVerdeOscuro font-bold flex items-center gap-2">
                <i class="fa-solid fa-users-gear text-nuvilaVerde"></i> Microentorno de Nuvila
            </h3>
            <div class="grid md:grid-cols-4 gap-6 text-sm text-gray-800">
                <div class="p-5 bg-white rounded-2xl border border-nuvilaHueso shadow-sm space-y-2">
                    <p class="font-bold text-nuvilaVerdeOscuro text-base"><i class="fa-solid fa-truck-ramp-box text-nuvilaVerde mr-1"></i> Proveedores</p>
                    <p class="leading-relaxed text-gray-700">BioAlei (esencias y glicerina), Elemental Botica (esencias naturales), El Capiri (agua purificada) y empaques personalizados de Grupo Bioempaques de México.</p>
                </div>
                <div class="p-5 bg-white rounded-2xl border border-nuvilaHueso shadow-sm space-y-2">
                    <p class="font-bold text-nuvilaVerdeOscuro text-base"><i class="fa-solid fa-share-nodes text-nuvilaVerde mr-1"></i> Intermediarios</p>
                    <p class="leading-relaxed text-gray-700">Uso de plataformas y redes sociales (Facebook, Instagram, TikTok) como tienda virtual primaria, y distribución proyectada en bazares o tiendas ecológicas de Morelos.</p>
                </div>
                <div class="p-5 bg-white rounded-2xl border border-nuvilaHueso shadow-sm space-y-2">
                    <p class="font-bold text-nuvilaVerdeOscuro text-base"><i class="fa-solid fa-hand-fist text-nuvilaVerde mr-1"></i> Competidores</p>
                    <p class="leading-relaxed text-gray-700">Marcas transnacionales líderes (Suavitel y Downy) equipadas con presupuestos masivos de marketing e infraestructura pesada en supermercados tradicionales.</p>
                </div>
                <div class="p-5 bg-white rounded-2xl border border-nuvilaHueso shadow-sm space-y-2">
                    <p class="font-bold text-nuvilaVerdeOscuro text-base"><i class="fa-solid fa-users text-nuvilaVerde mr-1"></i> Público y Clientes</p>
                    <p class="leading-relaxed text-gray-700">Jóvenes, estudiantes y familias interesadas en adoptar hábitos de consumo responsables que valoran la sustentabilidad y la transparencia en las marcas.</p>
                </div>
            </div>
        </div>

        <!-- SUBAPARTADO: MACROENTORNO -->
        <div class="space-y-4">
            <h3 class="font-serif text-2xl text-nuvilaVerdeOscuro font-bold flex items-center gap-2">
                <i class="fa-solid fa-earth-americas text-nuvilaVerde"></i> Macroentorno de Nuvila
            </h3>
            <div class="grid md:grid-cols-5 gap-4 text-sm text-gray-800">
                <div class="p-4 bg-nuvilaCrema/20 rounded-xl space-y-1">
                    <p class="font-bold text-nuvilaVerde text-base uppercase">Demográfico</p>
                    <p class="leading-relaxed text-gray-700">Morelos cuenta con cerca de dos millones de habitantes, con nuevas generaciones preocupadas por el entorno natural.</p>
                </div>
                <div class="p-4 bg-nuvilaCrema/20 rounded-xl space-y-1">
                    <p class="font-bold text-nuvilaVerde text-base uppercase">Económico</p>
                    <p class="leading-relaxed text-gray-700">Administración cuidadosa de recursos ante la inflación en transporte, envases y alza de materias primas.</p>
                </div>
                <div class="p-4 bg-nuvilaCrema/20 rounded-xl space-y-1">
                    <p class="font-bold text-nuvilaVerde text-base uppercase">Cultural</p>
                    <p class="leading-relaxed text-gray-700">Creciente conciencia social en México sobre la reducción de químicos agresivos y adopción de hábitos sustentables.</p>
                </div>
                <div class="p-4 bg-nuvilaCrema/20 rounded-xl space-y-1">
                    <p class="font-bold text-nuvilaVerde text-base uppercase">Político / Legal</p>
                    <p class="leading-relaxed text-gray-700">Cumplimiento rígido de normativas de etiquetado y leyes de comercialización de limpieza locales.</p>
                </div>
                <div class="p-4 bg-nuvilaCrema/20 rounded-xl space-y-1">
                    <p class="font-bold text-nuvilaVerde text-base uppercase">Tecnología</p>
                    <p class="leading-relaxed text-gray-700">Herramientas digitales básicas para el control de inventarios QR, redes dinámicas y gestión eficiente de pedidos.</p>
                </div>
            </div>
        </div>

        <!-- SUBAPARTADO: NUESTRO AMBIENTE -->
        <div class="grid md:grid-cols-2 gap-8 items-center bg-nuvilaCrema/20 p-8 rounded-3xl border border-nuvilaHueso">
            <div class="space-y-4">
                <h3 class="font-serif text-2xl text-nuvilaVerdeOscuro font-bold flex items-center gap-2">
                    <i class="fa-solid fa-seedling text-nuvilaVerde"></i> Nuestro Ambiente
                </h3>
                <p class="text-base text-gray-800 leading-relaxed">
                    La disponibilidad constante de agua purificada y materias primas naturales de base vegetal es indispensable para nuestra producción. Respondemos directamente a la preocupación social por la contaminación del agua y los desechos plásticos, implementando una fórmula biodegradable y un sistema de empaque premium reciclable tipo Refill para frenar de raíz el impacto ecológico.
                </p>
            </div>
            
            <!-- Implementación del mapa real de Google proporcionado por el usuario -->
            <div class="space-y-2">
                <p class="font-bold text-nuvilaVerdeOscuro text-base flex items-center gap-1.5"><i class="fa-solid fa-map-location-dot text-nuvilaVerde"></i> Ubicación del Centro Operativo</p>
                <div class="w-full h-56 rounded-2xl overflow-hidden shadow-md border border-nuvilaHueso">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1224.911070070406!2d-99.17373284697533!3d18.920344942253934!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85ce7573e8dae1a5%3A0x1ecb7636116a3ca1!2sAlestra!5e1!3m2!1ses-419!2smx!4v1782397200166!5m2!1ses-419!2smx" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>