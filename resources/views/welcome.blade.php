<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <title>Panorama | Raíces del Valle - CBTa No. 35</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background-color: #fafaf9;
            color: #1c1917;
            font-family: 'Georgia', 'Times New Roman', serif;
            line-height: 1.65;
        }
        .sans { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        a { text-decoration: none; }

        /* BARRA EDITORIAL SUPERIOR */
        .topbar {
            background-color: #064e3b;
            color: #fafaf9;
            padding: 8px 24px;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .topbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 10px;
        }
        .navbar {
            background-color: #ffffff;
            border-bottom: 3px solid #064e3b;
            padding: 18px 24px;
        }
        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
        }
        .brand { display: flex; align-items: center; gap: 14px; }
        .brand-mark {
            width: 48px; height: 48px;
            background-color: #064e3b;
            color: #fef3c7;
            border: 2px solid #d97706;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .brand-name { font-size: 22px; font-weight: bold; color: #064e3b; display: block; line-height: 1.1; }
        .brand-sub { font-size: 12px; color: #78716c; text-transform: uppercase; letter-spacing: 1px; }

        .nav-tabs { display: flex; flex-wrap: wrap; gap: 22px; }
        .nav-tabs a {
            color: #44403c;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding-bottom: 6px;
            border-bottom: 3px solid transparent;
            transition: 0.2s;
        }
        .nav-tabs a:hover, .nav-tabs a.active {
            color: #064e3b;
            border-bottom: 3px solid #d97706;
        }

        /* HERO ASIMÉTRICO */
        .hero {
            background-color: #f5f5f4;
            border-bottom: 2px solid #e7e5e4;
            padding: 52px 24px;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 36px;
            align-items: center;
        }
        @media (max-width: 860px) { .hero-grid { grid-template-columns: 1fr; } }

        .kicker {
            display: inline-block;
            color: #d97706;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }
        .hero h1 {
            font-size: 40px;
            color: #064e3b;
            line-height: 1.15;
            margin-bottom: 16px;
        }
        .hero p {
            font-size: 17px;
            color: #292524;
            margin-bottom: 26px;
        }
        .btn-group { display: flex; flex-wrap: wrap; gap: 14px; }
        .btn-main {
            background-color: #064e3b;
            color: #ffffff;
            padding: 13px 24px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .btn-main:hover { background-color: #047857; }
        .btn-outline {
            background-color: #ffffff;
            color: #064e3b;
            border: 2px solid #064e3b;
            padding: 11px 22px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }
        .btn-outline:hover { background-color: #ecfdf5; }

        .summary-panel {
            background-color: #ffffff;
            border: 2px solid #064e3b;
            border-top: 6px solid #d97706;
            border-radius: 10px;
            padding: 26px;
        }
        .summary-panel h3 {
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #064e3b;
            margin-bottom: 16px;
            border-bottom: 1px solid #e7e5e4;
            padding-bottom: 10px;
        }
        .stat-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px dashed #d6d3d1;
        }
        .stat-row:last-child { border-bottom: none; }
        .stat-lbl { font-size: 14px; color: #57534e; font-weight: 600; }
        .stat-val { font-size: 24px; font-weight: 800; color: #064e3b; }

        /* SECCIONES */
        .section { padding: 56px 24px; }
        .section-tinted { background-color: #f5f5f4; border-top: 1px solid #e7e5e4; border-bottom: 1px solid #e7e5e4; padding: 56px 24px; }
        .sec-title { margin-bottom: 32px; max-width: 820px; }
        .sec-title h2 { font-size: 32px; color: #064e3b; margin-bottom: 10px; }
        .sec-title p { font-size: 16px; color: #44403c; }

        /* BLOQUE DEFINICIÓN GENERAL */
        .editorial-article {
            background-color: #ffffff;
            border: 1px solid #d6d3d1;
            border-left: 6px solid #064e3b;
            border-radius: 8px;
            padding: 32px;
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 28px;
        }
        @media (max-width: 820px) { .editorial-article { grid-template-columns: 1fr; } }
        .editorial-article p { font-size: 16px; color: #292524; margin-bottom: 14px; }
        .key-points {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 8px;
            padding: 20px;
        }
        .key-points h4 { color: #064e3b; font-size: 14px; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 12px; }
        .key-points li { list-style: none; font-size: 14px; margin-bottom: 10px; color: #1c1917; display: flex; gap: 10px; }
        .key-points li i { color: #d97706; margin-top: 4px; }

        /* 6 TARJETAS CON IMÁGENES */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 26px;
        }
        .card {
            background-color: #ffffff;
            border: 2px solid #064e3b;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        .card-img {
            width: 100%;
            height: 200px;
            background-color: #e7e5e4;
            border-bottom: 2px solid #064e3b;
        }
        .card-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .card-content { padding: 22px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
        .card-tag {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            color: #d97706;
            letter-spacing: 1px;
            margin-bottom: 6px;
            display: block;
        }
        .card-content h3 { font-size: 20px; color: #064e3b; margin-bottom: 10px; }
        .card-content p { font-size: 14.5px; color: #292524; margin-bottom: 14px; }
        .card-note {
            background-color: #fafaf9;
            border-top: 1px solid #e7e5e4;
            padding-top: 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: #064e3b;
        }

        /* LÍNEA DE TIEMPO DEL IMPACTO */
        .timeline {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
            gap: 22px;
        }
        .time-box {
            background-color: #ffffff;
            border: 2px solid #064e3b;
            border-radius: 10px;
            padding: 24px;
            position: relative;
        }
        .time-badge {
            display: inline-block;
            background-color: #d97706;
            color: #ffffff;
            font-size: 12px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 4px;
            margin-bottom: 12px;
        }
        .time-box h3 { font-size: 19px; color: #064e3b; margin-bottom: 8px; }
        .time-box p { font-size: 14.5px; color: #292524; }

        /* FOOTER */
        .footer {
            background-color: #064e3b;
            color: #fafaf9;
            padding: 32px 24px;
            text-align: center;
            font-size: 13px;
        }
        .footer strong { font-size: 16px; color: #fef3c7; display: block; margin-bottom: 6px; }
    </style>
</head>
<body>

    <div class="topbar sans">
        <div class="topbar-inner">
            <span><i class="fa-solid fa-school"></i> Proyecto Escolar • CBTa No. 35 (Valle de Chalco)</span>
            <span><i class="fa-solid fa-user-pen"></i> Autora: <strong>Chalchi Escobar Estephany Giselle</strong></span>
        </div>
    </div>

    <nav class="navbar sans">
        <div class="nav-inner">
            <a href="{{ route('inicio') }}" class="brand">
                <div class="brand-mark"><i class="fa-solid fa-tree"></i></div>
                <div>
                    <span class="brand-name">Raíces del Valle</span>
                    <span class="brand-sub">Acción Forestal • CBTa No. 35</span>
                </div>
            </a>

            <div class="nav-tabs">
                <a href="{{ route('inicio') }}" class="active">Panorama</a>
                <a href="{{ route('guia') }}">Guía de Plantación</a>
                <a href="{{ route('especies') }}">Flora Nativa</a>
                <a href="{{ route('avance') }}">Avance Real</a>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="container hero-grid">
            <div>
                <span class="kicker sans"><i class="fa-solid fa-seedling"></i> Iniciativa Estudiantil CBTa No. 35</span>
                <h1>Restauración Forestal y Conciencia Ambiental</h1>
                <p class="sans">
                    <strong>Raíces del Valle</strong> es una iniciativa impulsada desde el <strong>CBTa No. 35</strong> para difundir para qué sirve la reforestación, cómo se ejecuta técnicamente y qué beneficios aporta a los ecosistemas, el clima y la calidad de vida de toda sociedad.
                </p>
                <div class="btn-group sans">
                    <a href="{{ route('guia') }}" class="btn-main"><i class="fa-solid fa-book-open"></i> Aprender a Reforestar</a>
                    <a href="{{ route('especies') }}" class="btn-outline"><i class="fa-solid fa-leaf"></i> Ver Flora Nativa</a>
                </div>
            </div>

            <div class="summary-panel sans">
                <h3><i class="fa-solid fa-chart-simple"></i> Registro de Acción Comunitaria</h3>
                <div class="stat-row">
                    <span class="stat-lbl">Árboles Establecidos</span>
                    <span class="stat-val" id="stat-arboles">0</span>
                </div>
                <div class="stat-row">
                    <span class="stat-lbl">Jornadas Documentadas</span>
                    <span class="stat-val" id="stat-jornadas">0</span>
                </div>
                <div class="stat-row">
                    <span class="stat-lbl">Especies Estudiadas</span>
                    <span class="stat-val">6</span>
                </div>
            </div>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="sec-title">
                <span class="kicker sans">Fundamentos Ecológicos</span>
                <h2>¿Qué es la reforestación y para qué sirve?</h2>
            </div>

            <div class="editorial-article sans">
                <div>
                    <p>
                        La <strong>reforestación</strong> es el proceso planificado de restablecer la cobertura arbórea en suelos que han perdido su vegetación original debido a la expansión urbana, incendios forestales, tala o desgaste agrícola.
                    </p>
                    <p>
                        En términos generales, reforestar sirve para <strong>reactivar los ciclos naturales del planeta</strong>: un ecosistema con árboles regula la temperatura, filtra el agua de lluvia hacia el subsuelo, captura gases contaminantes, evita que el viento y el agua erosionen la tierra fértil y ofrece refugio a cientos de especies silvestres.
                    </p>
                </div>
                <div class="key-points">
                    <h4>Claves de una reforestación efectiva</h4>
                    <ul>
                        <li><i class="fa-solid fa-check-double"></i><span>Usar especies nativas adaptadas al clima y suelo local.</span></li>
                        <li><i class="fa-solid fa-check-double"></i><span>Preparar el terreno con materia orgánica antes de plantar.</span></li>
                        <li><i class="fa-solid fa-check-double"></i><span>Garantizar riego y monitoreo durante los primeros 2 años.</span></li>
                        <li><i class="fa-solid fa-check-double"></i><span>Integrar educación ambiental desde escuelas como el CBTa 35.</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section-tinted">
        <div class="container">
            <div class="sec-title">
                <span class="kicker sans">Servicios Ambientales</span>
                <h2>¿Para qué sirve cada árbol que plantamos?</h2>
                <p class="sans">Más allá de mejorar el paisaje, la cubierta forestal cumple seis funciones vitales para el equilibrio ecológico y el bienestar humano en cualquier región:</p>
            </div>

            <div class="cards-grid sans">
                <div class="card">
                    <div class="card-img">
                        <img src="/img/clima.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/clima.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/clima.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/clima.png';}"
                             alt="Captura de Carbono">
                    </div>
                    <div class="card-content">
                        <div>
                            <span class="card-tag">Regulación Climática</span>
                            <h3>Secuestro de Carbono (CO₂)</h3>
                            <p>Durante la fotosíntesis, los árboles absorben dióxido de carbono de la atmósfera y lo almacenan en su biomasa, reduciendo los gases responsables del calentamiento global.</p>
                        </div>
                        <div class="card-note"><i class="fa-solid fa-temperature-low"></i> Un árbol maduro retiene hasta 22 kg de CO₂ al año.</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-img">
                        <img src="/img/agua.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/agua.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/agua.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/agua.png';}"
                             alt="Ciclo Hidrológico">
                    </div>
                    <div class="card-content">
                        <div>
                            <span class="card-tag">Ciclo del Agua</span>
                            <h3>Recarga de Mantos Acuíferos</h3>
                            <p>Las raíces abren conductos naturales en la tierra que permiten que el agua de lluvia se filtre lentamente hacia el subsuelo, abasteciendo pozos, ríos y manantiales.</p>
                        </div>
                        <div class="card-note"><i class="fa-solid fa-droplet"></i> Previene inundaciones y asegura reservas de agua dulce.</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-img">
                        <img src="/img/suelo.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/suelo.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/suelo.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/suelo.png';}"
                             alt="Protección de Suelos">
                    </div>
                    <div class="card-content">
                        <div>
                            <span class="card-tag">Conservación Edáfica</span>
                            <h3>Freno a la Erosión y Desertificación</h3>
                            <p>El entramado de raíces amarra el suelo evitando que el viento o la lluvia arrastren los nutrientes, mientras la hojarasca descompuesta regenera la fertilidad de la tierra.</p>
                        </div>
                        <div class="card-note"><i class="fa-solid fa-layer-group"></i> Mantiene suelos productivos para la agricultura y flora silvestre.</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-img">
                        <img src="/img/aire.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/aire.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/aire.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/aire.png';}"
                             alt="Calidad del Aire">
                    </div>
                    <div class="card-content">
                        <div>
                            <span class="card-tag">Salud Respiratoria</span>
                            <h3>Filtración de Aire y Oxígeno</h3>
                            <p>Las hojas atrapan partículas suspendidas de polvo, humo y contaminantes urbanos, devolviendo oxígeno limpio indispensable para la salud pública.</p>
                        </div>
                        <div class="card-note"><i class="fa-solid fa-wind"></i> Produce alrededor de 118 kg de oxígeno puro anualmente.</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-img">
                        <img src="/img/fauna.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/fauna.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/fauna.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/fauna.png';}"
                             alt="Biodiversidad y Polinizadores">
                    </div>
                    <div class="card-content">
                        <div>
                            <span class="card-tag">Ecosistemas Vivos</span>
                            <h3>Hábitat de Fauna y Polinizadores</h3>
                            <p>Brinda alimento, anidación y corredores seguros para aves, abejas, mariposas y fauna benéfica encargada de polinizar cultivos y mantener el equilibrio biológico.</p>
                        </div>
                        <div class="card-note"><i class="fa-solid fa-bug"></i> Sostiene la cadena alimentaria y la producción agrícola.</div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-img">
                        <img src="/img/urbano.jpg"
                             onerror="if(!this.dataset.t){this.dataset.t=1;this.src='/urbano.jpg';}else if(this.dataset.t==1){this.dataset.t=2;this.src='/img/urbano.webp';}else if(this.dataset.t==2){this.dataset.t=3;this.src='/img/urbano.png';}"
                             alt="Microclima Urbano">
                    </div>
                    <div class="card-content">
                        <div>
                            <span class="card-tag">Confort Térmico</span>
                            <h3>Reducción de Islas de Calor</h3>
                            <p>Mediante sombra directa y evapotranspiración, las áreas arboladas disminuyen la temperatura ambiental en ciudades, escuelas y comunidades, además de amortiguar el ruido.</p>
                        </div>
                        <div class="card-note"><i class="fa-solid fa-sun"></i> Baja entre 2 °C y 4 °C la sensación térmica local.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="sec-title">
                <span class="kicker sans">Proyección a Futuro</span>
                <h2>¿Qué sucede cuando cuidamos una reforestación?</h2>
                <p class="sans">El valor de plantar un árbol se multiplica con el paso del tiempo si recibe seguimiento adecuado:</p>
            </div>

            <div class="timeline sans">
                <div class="time-box">
                    <span class="time-badge">AÑO 1 • ESTABLECIMIENTO</span>
                    <h3>Enraizamiento y Adaptación</h3>
                    <p>Con riego de auxilio y protección contra plagas o pisoteo, el árbol desarrolla raíces profundas que le permitirán sobrevivir de forma autónoma las temporadas secas.</p>
                </div>
                <div class="time-box">
                    <span class="time-badge">AÑO 5 • CONSOLIDACIÓN</span>
                    <h3>Sombra, Microclima y Fauna</h3>
                    <p>Su copa comienza a generar sombra efectiva, reduce tolvaneras locales, aporta materia orgánica al suelo y atrae aves e insectos polinizadores.</p>
                </div>
                <div class="time-box">
                    <span class="time-badge">AÑO 15+ • MADUREZ ECOLÓGICA</span>
                    <h3>Legado Ambiental Permanente</h3>
                    <p>Opera a máxima capacidad capturando carbono, infiltrando miles de litros de agua de lluvia al año y protegiendo a las futuras generaciones.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer sans">
        <strong>Raíces del Valle • Acción Forestal</strong>
        Iniciativa Ambiental del CBTa No. 35 • Desarrollado por Chalchi Escobar Estephany Giselle (2026)
    </footer>

    <script>
        const STORAGE_KEY = 'raices_valle_reportes';
        const registros = JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        const total = registros.reduce((acc, item) => acc + (parseInt(item.arboles, 10) || 0), 0);
        document.getElementById('stat-arboles').textContent = total;
        document.getElementById('stat-jornadas').textContent = registros.length;
    </script>
</body>
</html>