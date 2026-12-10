<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <title>Flora Nativa | Raíces del Valle - CBTa No. 35</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: #fafaf9; color: #1c1917; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.65; }
        .serif { font-family: 'Georgia', 'Times New Roman', serif; }
        a { text-decoration: none; }

        .topbar { background-color: #064e3b; color: #fafaf9; padding: 8px 24px; font-size: 12px; }
        .topbar-inner, .nav-inner, .container { max-width: 1200px; margin: 0 auto; }
        .topbar-inner { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; }

        .navbar { background-color: #ffffff; border-bottom: 3px solid #064e3b; padding: 18px 24px; }
        .nav-inner { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 18px; }
        .brand { display: flex; align-items: center; gap: 14px; }
        .brand-mark { width: 48px; height: 48px; background-color: #064e3b; color: #fef3c7; border: 2px solid #d97706; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .brand-name { font-size: 22px; font-weight: bold; color: #064e3b; display: block; line-height: 1.1; }
        .brand-sub { font-size: 12px; color: #78716c; text-transform: uppercase; letter-spacing: 1px; }

        .nav-tabs { display: flex; flex-wrap: wrap; gap: 22px; }
        .nav-tabs a { color: #44403c; font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; padding-bottom: 6px; border-bottom: 3px solid transparent; }
        .nav-tabs a:hover, .nav-tabs a.active { color: #064e3b; border-bottom: 3px solid #d97706; }

        .page-head { background-color: #f5f5f4; border-bottom: 2px solid #e7e5e4; padding: 40px 24px; }
        .kicker { color: #d97706; font-weight: 800; font-size: 12px; text-transform: uppercase; letter-spacing: 1.5px; display: block; margin-bottom: 8px; }
        .page-head h1 { font-size: 34px; color: #064e3b; margin-bottom: 10px; }
        .page-head p { font-size: 16px; color: #44403c; max-width: 820px; }

        .section { padding: 48px 24px; }

        .filters { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 32px; }
        .f-btn {
            background-color: #ffffff;
            color: #064e3b;
            border: 2px solid #064e3b;
            padding: 9px 18px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            cursor: pointer;
            transition: 0.2s;
        }
        .f-btn:hover, .f-btn.active {
            background-color: #064e3b;
            color: #fef3c7;
        }

        .species-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 24px; }
        .sp-card {
            background-color: #ffffff;
            border: 2px solid #064e3b;
            border-top: 6px solid #d97706;
            border-radius: 10px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sp-badge {
            display: inline-block;
            background-color: #ecfdf5;
            color: #064e3b;
            border: 1px solid #a7f3d0;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 4px 10px;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        .sp-card h3 { font-size: 22px; color: #064e3b; margin-bottom: 2px; }
        .sp-sci { display: block; font-style: italic; font-size: 14px; color: #78716c; margin-bottom: 12px; }
        .sp-desc { font-size: 14.5px; color: #292524; margin-bottom: 16px; }

        .sp-specs {
            background-color: #fafaf9;
            border: 1px solid #e7e5e4;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 14px;
            font-size: 13px;
        }
        .sp-specs div { display: flex; justify-content: space-between; padding: 4px 0; border-bottom: 1px dashed #d6d3d1; }
        .sp-specs div:last-child { border-bottom: none; }
        .sp-specs span { color: #57534e; font-weight: 600; }
        .sp-specs strong { color: #064e3b; }

        .sp-utility {
            background-color: #fef3c7;
            border-left: 4px solid #d97706;
            padding: 10px 12px;
            font-size: 13px;
            color: #1c1917;
            border-radius: 0 6px 6px 0;
        }

        .footer { background-color: #064e3b; color: #fafaf9; padding: 32px 24px; text-align: center; font-size: 13px; }
        .footer strong { font-size: 16px; color: #fef3c7; display: block; margin-bottom: 6px; }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="topbar-inner">
            <span><i class="fa-solid fa-school"></i> Proyecto Escolar • CBTa No. 35 (Valle de Chalco)</span>
            <span><i class="fa-solid fa-user-pen"></i> Autora: <strong>Chalchi Escobar Estephany Giselle</strong></span>
        </div>
    </div>

    <nav class="navbar">
        <div class="nav-inner">
            <a href="{{ route('inicio') }}" class="brand">
                <div class="brand-mark"><i class="fa-solid fa-tree"></i></div>
                <div>
                    <span class="brand-name serif">Raíces del Valle</span>
                    <span class="brand-sub">Acción Forestal • CBTa No. 35</span>
                </div>
            </a>
            <div class="nav-tabs">
                <a href="{{ route('inicio') }}">Panorama</a>
                <a href="{{ route('guia') }}">Guía de Plantación</a>
                <a href="{{ route('especies') }}" class="active">Flora Nativa</a>
                <a href="{{ route('avance') }}">Avance Real</a>
            </div>
        </div>
    </nav>

    <header class="page-head">
        <div class="container">
            <span class="kicker">Catálogo Botánico de Reforestación</span>
            <h1 class="serif">Especies Nativas y su Función Ecológica</h1>
            <p>Seleccionar especies nativas garantiza mayor supervivencia, ahorro de agua y alimento seguro para los polinizadores locales. Filtra las especies según el objetivo ambiental de tu plantación.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="filters">
                <button class="f-btn active" onclick="filtrar('todas', this)">Todas las Especies (6)</button>
                <button class="f-btn" onclick="filtrar('agua', this)"><i class="fa-solid fa-droplet"></i> Recarga Hídrica</button>
                <button class="f-btn" onclick="filtrar('suelo', this)"><i class="fa-solid fa-layer-group"></i> Fijación de Suelo</button>
                <button class="f-btn" onclick="filtrar('polinizadores', this)"><i class="fa-solid fa-bug"></i> Polinizadores</button>
                <button class="f-btn" onclick="filtrar('sombra', this)"><i class="fa-solid fa-umbrella-beach"></i> Sombra y Aire</button>
            </div>

            <div class="species-grid" id="catalogo">
                <article class="sp-card" data-cat="agua sombra">
                    <div>
                        <span class="sp-badge"><i class="fa-solid fa-droplet"></i> Recarga Hídrica</span>
                        <h3 class="serif">Encino Blanco</h3>
                        <span class="sp-sci">Quercus rugosa</span>
                        <p class="sp-desc">Árbol forestal robusto de copa amplia y raíces profundas que actúan como esponjas naturales, facilitando la infiltración del agua de lluvia hacia los mantos freáticos.</p>
                        <div class="sp-specs">
                            <div><span>Altura madura:</span><strong>10 a 20 metros</strong></div>
                            <div><span>Requerimiento hídrico:</span><strong>Bajo (ya establecido)</strong></div>
                            <div><span>Tipo de follaje:</span><strong>Perennifolio / Semicaducifolio</strong></div>
                        </div>
                    </div>
                    <div class="sp-utility"><strong>¿Para qué sirve?</strong> Captura grandes cantidades de CO₂, produce bellotas para aves y mamíferos y regenera suelos forestales.</div>
                </article>

                <article class="sp-card" data-cat="suelo polinizadores">
                    <div>
                        <span class="sp-badge"><i class="fa-solid fa-layer-group"></i> Rehabilitación de Suelo</span>
                        <h3 class="serif">Mezquite</h3>
                        <span class="sp-sci">Prosopis laevigata</span>
                        <p class="sp-desc">Especie altamente resistente a la sequía y a suelos pobres o salinos. Sus raíces fijan nitrógeno atmosférico en la tierra, devolviendo fertilidad a terrenos degradados.</p>
                        <div class="sp-specs">
                            <div><span>Altura madura:</span><strong>6 a 12 metros</strong></div>
                            <div><span>Requerimiento hídrico:</span><strong>Muy bajo</strong></div>
                            <div><span>Resistencia:</span><strong>Alta tolerancia a sequía</strong></div>
                        </div>
                    </div>
                    <div class="sp-utility"><strong>¿Para qué sirve?</strong> Frena la desertificación, nutre el suelo de forma natural y sus flores alimentan a abejas melíferas.</div>
                </article>

                <article class="sp-card" data-cat="sombra agua">
                    <div>
                        <span class="sp-badge"><i class="fa-solid fa-umbrella-beach"></i> Confort Térmico y Sombra</span>
                        <h3 class="serif">Fresno</h3>
                        <span class="sp-sci">Fraxinus uhdei</span>
                        <p class="sp-desc">Árbol de crecimiento moderado a rápido y follaje frondoso, ideal para áreas escolares, parques y bordes de caminos donde se busca reducir la radiación solar y el polvo.</p>
                        <div class="sp-specs">
                            <div><span>Altura madura:</span><strong>12 a 25 metros</strong></div>
                            <div><span>Requerimiento hídrico:</span><strong>Medio</strong></div>
                            <div><span>Crecimiento:</span><strong>Rápido con riego inicial</strong></div>
                        </div>
                    </div>
                    <div class="sp-utility"><strong>¿Para qué sirve?</strong> Disminuye islas de calor urbanas, filtra partículas suspendidas del aire y amortigua el ruido ambiental.</div>
                </article>

                <article class="sp-card" data-cat="suelo agua">
                    <div>
                        <span class="sp-badge"><i class="fa-solid fa-wind"></i> Barrera Rompevientos</span>
                        <h3 class="serif">Pino Moctezuma</h3>
                        <span class="sp-sci">Pinus montezumae</span>
                        <p class="sp-desc">Conífera emblemática de los bosques templados de México con acículas largas que interceptan la neblina y protegen el suelo del impacto directo de las lluvias torrenciales.</p>
                        <div class="sp-specs">
                            <div><span>Altura madura:</span><strong>15 a 30 metros</strong></div>
                            <div><span>Requerimiento hídrico:</span><strong>Bajo a medio</strong></div>
                            <div><span>Tipo de follaje:</span><strong>Perenne todo el año</strong></div>
                        </div>
                    </div>
                    <div class="sp-utility"><strong>¿Para qué sirve?</strong> Detiene tolvaneras, amarra laderas evitando deslaves y mantiene producción constante de oxígeno todo el año.</div>
                </article>

                <article class="sp-card" data-cat="polinizadores suelo">
                    <div>
                        <span class="sp-badge"><i class="fa-solid fa-bug"></i> Especie Pionera y Polinizadora</span>
                        <h3 class="serif">Tepozán</h3>
                        <span class="sp-sci">Buddleja cordata</span>
                        <p class="sp-desc">Árbol nativo de rápida adaptación que coloniza terrenos perturbados, preparando el microclima para que posteriormente puedan crecer otras especies de mayor talla.</p>
                        <div class="sp-specs">
                            <div><span>Altura madura:</span><strong>4 a 10 metros</strong></div>
                            <div><span>Requerimiento hídrico:</span><strong>Muy bajo</strong></div>
                            <div><span>Floración:</span><strong>Abundante y aromática</strong></div>
                        </div>
                    </div>
                    <div class="sp-utility"><strong>¿Para qué sirve?</strong> Atrae mariposas, abejas y colibríes, y estabiliza rápidamente suelos erosionados o pedregosos.</div>
                </article>

                <article class="sp-card" data-cat="polinizadores suelo">
                    <div>
                        <span class="sp-badge"><i class="fa-solid fa-sun"></i> Protección y Apicultura</span>
                        <h3 class="serif">Huizache</h3>
                        <span class="sp-sci">Vachellia farnesiana</span>
                        <p class="sp-desc">Árbol espinoso muy rústico que prospera en condiciones difíciles, aporta hojarasca rica en materia orgánica y protege el perímetro de zonas en restauración.</p>
                        <div class="sp-specs">
                            <div><span>Altura madura:</span><strong>3 a 8 metros</strong></div>
                            <div><span>Requerimiento hídrico:</span><strong>Muy bajo</strong></div>
                            <div><span>Crecimiento:</span><strong>Rápido en zonas soleadas</strong></div>
                        </div>
                    </div>
                    <div class="sp-utility"><strong>¿Para qué sirve?</strong> Enriquece tierras agotadas, sirve como cerco vivo protector y provee néctar clave para polinizadores nativos.</div>
                </article>
            </div>
        </div>
    </section>

    <footer class="footer">
        <strong>Raíces del Valle • Acción Forestal</strong>
        Iniciativa Ambiental del CBTa No. 35 • Desarrollado por Chalchi Escobar Estephany Giselle (2026)
    </footer>

    <script>
        function filtrar(categoria, btn) {
            document.querySelectorAll('.f-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            document.querySelectorAll('.sp-card').forEach(card => {
                const cats = card.getAttribute('data-cat');
                if (categoria === 'todas' || cats.includes(categoria)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>