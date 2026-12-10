<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <title>Guía de Plantación | Raíces del Valle - CBTa No. 35</title>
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
        .steps-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 22px; margin-bottom: 48px; }
        .step-card { background-color: #ffffff; border: 2px solid #064e3b; border-radius: 10px; padding: 24px; }
        .step-num { display: inline-block; background-color: #064e3b; color: #fef3c7; font-weight: 800; font-size: 12px; padding: 4px 12px; border-radius: 4px; margin-bottom: 12px; }
        .step-card h3 { font-size: 19px; color: #064e3b; margin-bottom: 8px; }
        .step-card p { font-size: 14px; color: #292524; }

        .calc-box {
            background-color: #ffffff;
            border: 2px solid #064e3b;
            border-top: 6px solid #d97706;
            border-radius: 10px;
            padding: 30px;
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: 28px;
            align-items: center;
        }
        @media (max-width: 820px) { .calc-box { grid-template-columns: 1fr; } }
        .calc-box h2 { font-size: 24px; color: #064e3b; margin-bottom: 10px; }
        .calc-input-wrap { margin-top: 16px; }
        .calc-input-wrap label { display: block; font-size: 13px; font-weight: 700; text-transform: uppercase; color: #44403c; margin-bottom: 6px; }
        .calc-input-wrap input {
            width: 100%; padding: 12px; font-size: 18px; font-weight: 800;
            border: 2px solid #064e3b; border-radius: 6px; background-color: #fafaf9; color: #064e3b;
        }
        .calc-results { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 14px; }
        .res-item { background-color: #ecfdf5; border: 1px solid #064e3b; border-radius: 8px; padding: 16px; text-align: center; }
        .res-val { font-size: 24px; font-weight: 900; color: #064e3b; }
        .res-lbl { font-size: 12px; font-weight: 700; color: #44403c; text-transform: uppercase; margin-top: 4px; }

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
                <a href="{{ route('guia') }}" class="active">Guía de Plantación</a>
                <a href="{{ route('especies') }}">Flora Nativa</a>
                <a href="{{ route('avance') }}">Avance Real</a>
            </div>
        </div>
    </nav>

    <header class="page-head">
        <div class="container">
            <span class="kicker">Manual Técnico de Campo</span>
            <h1 class="serif">¿Cómo se realiza una plantación exitosa?</h1>
            <p>Plantar un árbol requiere técnica para asegurar que sobreviva y cumpla sus funciones ambientales. Sigue estos cuatro pasos fundamentales aplicables a cualquier terreno escolar, urbano o rural.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="steps-grid">
                <div class="step-card">
                    <span class="step-num">PASO 01 • TRAZO Y CEPA</span>
                    <h3 class="serif">Apertura de Cepa (40×40×40 cm)</h3>
                    <p>Cava un hoyo cuadrado de al menos 40 cm de profundidad y ancho, separando la tierra superficial (más fértil) de la tierra profunda. Respeta una distancia mínima de 3 a 5 metros entre árboles para que sus raíces y copas crezcan sin competir.</p>
                </div>
                <div class="step-card">
                    <span class="step-num">PASO 02 • SUSTRATO</span>
                    <h3 class="serif">Mezcla Orgánica y Retención</h3>
                    <p>Mezcla la tierra extraída con composta madura o humus de lombriz. Esto mejora la aireación de las raíces, aporta nutrientes esenciales y ayuda a conservar la humedad en el suelo por más tiempo.</p>
                </div>
                <div class="step-card">
                    <span class="step-num">PASO 03 • PLANTACIÓN</span>
                    <h3 class="serif">Colocación del Cepellón</h3>
                    <p>Retira con cuidado la bolsa de vivero sin romper el cepellón de tierra. Coloca el árbol recto de modo que el cuello de la raíz quede exactamente al nivel del suelo y compacta suavemente para eliminar bolsas de aire.</p>
                </div>
                <div class="step-card">
                    <span class="step-num">PASO 04 • CAJETE Y RIEGO</span>
                    <h3 class="serif">Bordo de Riego y Tutoreo</h3>
                    <p>Forma un borde circular alrededor del tronco (cajete) para captar el agua de riego o lluvia, aplica un primer riego abundante de asentamiento y coloca un tutor de madera si hay vientos fuertes.</p>
                </div>
            </div>

            <div class="calc-box">
                <div>
                    <span class="kicker">Herramienta de Planeación</span>
                    <h2 class="serif">Calculadora de Insumos y Beneficio</h2>
                    <p>Ingresa cuántos árboles planeas plantar para calcular el agua inicial, la composta, el espacio requerido y el beneficio ambiental estimado al madurar:</p>
                    <div class="calc-input-wrap">
                        <label for="num-arboles">Cantidad de árboles a plantar:</label>
                        <input type="number" id="num-arboles" value="10" min="1" max="5000" oninput="calcularInsumos()">
                    </div>
                </div>

                <div class="calc-results">
                    <div class="res-item">
                        <div class="res-val" id="res-agua">150 L</div>
                        <div class="res-lbl">Agua Riego Inicial</div>
                    </div>
                    <div class="res-item">
                        <div class="res-val" id="res-composta">30 kg</div>
                        <div class="res-lbl">Composta Sugerida</div>
                    </div>
                    <div class="res-item">
                        <div class="res-val" id="res-area">90 m²</div>
                        <div class="res-lbl">Superficie Estimada</div>
                    </div>
                    <div class="res-item">
                        <div class="res-val" id="res-co2">220 kg</div>
                        <div class="res-lbl">Captura CO₂ / Año</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <strong>Raíces del Valle • Acción Forestal</strong>
        Iniciativa Ambiental del CBTa No. 35 • Desarrollado por Chalchi Escobar Estephany Giselle (2026)
    </footer>

    <script>
        function calcularInsumos() {
            const n = Math.max(1, parseInt(document.getElementById('num-arboles').value, 10) || 1);
            document.getElementById('res-agua').textContent = (n * 15).toLocaleString('es-MX') + ' L';
            document.getElementById('res-composta').textContent = (n * 3).toLocaleString('es-MX') + ' kg';
            document.getElementById('res-area').textContent = (n * 9).toLocaleString('es-MX') + ' m²';
            document.getElementById('res-co2').textContent = (n * 22).toLocaleString('es-MX') + ' kg';
        }
    </script>
</body>
</html>