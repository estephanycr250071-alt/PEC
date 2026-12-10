<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light only">
    <title>Avance Real | Raíces del Valle - CBTa No. 35</title>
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

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 42px;
        }
        .metric-card {
            background-color: #ffffff;
            border: 2px solid #064e3b;
            border-top: 6px solid #d97706;
            border-radius: 10px;
            padding: 22px;
            text-align: center;
        }
        .metric-icon {
            width: 44px; height: 44px;
            background-color: #ecfdf5;
            color: #064e3b;
            border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 18px;
            margin-bottom: 10px;
        }
        .metric-val { font-size: 30px; font-weight: 900; color: #064e3b; line-height: 1.1; }
        .metric-lbl { font-size: 12px; font-weight: 700; text-transform: uppercase; color: #57534e; margin-top: 6px; letter-spacing: 0.6px; }

        .tracker-layout {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 28px;
            align-items: start;
        }
        @media (max-width: 880px) { .tracker-layout { grid-template-columns: 1fr; } }

        .form-box, .log-box {
            background-color: #ffffff;
            border: 2px solid #064e3b;
            border-radius: 10px;
            padding: 26px;
        }
        .form-box h2, .log-box h2 { font-size: 22px; color: #064e3b; margin-bottom: 16px; border-bottom: 1px solid #e7e5e4; padding-bottom: 10px; }

        .field { margin-bottom: 14px; }
        .field label { display: block; font-size: 12px; font-weight: 800; text-transform: uppercase; color: #44403c; margin-bottom: 5px; }
        .field input, .field select, .field textarea {
            width: 100%;
            padding: 10px 12px;
            font-size: 14px;
            border: 2px solid #d6d3d1;
            border-radius: 6px;
            background-color: #fafaf9;
            color: #1c1917;
            font-family: inherit;
        }
        .field input:focus, .field select:focus, .field textarea:focus {
            outline: none;
            border-color: #064e3b;
            background-color: #ffffff;
        }

        .btn-submit {
            width: 100%;
            background-color: #064e3b;
            color: #ffffff;
            border: none;
            padding: 13px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            cursor: pointer;
            margin-top: 6px;
        }
        .btn-submit:hover { background-color: #047857; }

        .log-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #e7e5e4; padding-bottom: 10px; }
        .log-header h2 { margin-bottom: 0; border-bottom: none; padding-bottom: 0; }
        .btn-clear {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 6px 12px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-clear:hover { background-color: #fee2e2; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background-color: #064e3b; color: #fef3c7; text-align: left; padding: 10px 12px; font-size: 12px; text-transform: uppercase; letter-spacing: 0.6px; }
        td { padding: 11px 12px; border-bottom: 1px solid #e7e5e4; vertical-align: top; }
        tr:nth-child(even) td { background-color: #fafaf9; }
        .btn-del {
            background: none;
            border: none;
            color: #b91c1c;
            cursor: pointer;
            font-size: 14px;
            padding: 4px;
        }
        .empty-msg { text-align: center; padding: 32px 16px; color: #78716c; font-size: 14px; }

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
                <a href="{{ route('especies') }}">Flora Nativa</a>
                <a href="{{ route('avance') }}" class="active">Avance Real</a>
            </div>
        </div>
    </nav>

    <header class="page-head">
        <div class="container">
            <span class="kicker">Monitoreo y Resultados Ambientales</span>
            <h1 class="serif">Bitácora de Reforestación e Impacto Acumulado</h1>
            <p>Registra cada jornada de plantación realizada por la comunidad estudiantil. El sistema calcula automáticamente el total de árboles establecidos y el beneficio ambiental anual estimado.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="metrics-grid">
                <div class="metric-card">
                    <div class="metric-icon"><i class="fa-solid fa-tree"></i></div>
                    <div class="metric-val" id="tot-arboles">0</div>
                    <div class="metric-lbl">Árboles Plantados</div>
                </div>
                <div class="metric-card">
                    <div class="metric-icon"><i class="fa-solid fa-cloud"></i></div>
                    <div class="metric-val" id="tot-co2">0 kg</div>
                    <div class="metric-lbl">CO₂ Capturado / Año</div>
                </div>
                <div class="metric-card">
                    <div class="metric-icon"><i class="fa-solid fa-wind"></i></div>
                    <div class="metric-val" id="tot-o2">0 kg</div>
                    <div class="metric-lbl">Oxígeno Generado / Año</div>
                </div>
                <div class="metric-card">
                    <div class="metric-icon"><i class="fa-solid fa-droplet"></i></div>
                    <div class="metric-val" id="tot-agua">0 L</div>
                    <div class="metric-lbl">Infiltración Hídrica / Año</div>
                </div>
            </div>

            <div class="tracker-layout">
                <div class="form-box">
                    <h2 class="serif"><i class="fa-solid fa-plus-circle"></i> Registrar Jornada</h2>
                    <form id="form-registro" onsubmit="agregarRegistro(event)">
                        <div class="field">
                            <label for="fecha">Fecha de Plantación</label>
                            <input type="date" id="fecha" required>
                        </div>
                        <div class="field">
                            <label for="especie">Especie Nativa</label>
                            <select id="especie" required>
                                <option value="Encino Blanco">Encino Blanco (Quercus rugosa)</option>
                                <option value="Mezquite">Mezquite (Prosopis laevigata)</option>
                                <option value="Fresno">Fresno (Fraxinus uhdei)</option>
                                <option value="Pino Moctezuma">Pino Moctezuma (Pinus montezumae)</option>
                                <option value="Tepozán">Tepozán (Buddleja cordata)</option>
                                <option value="Huizache">Huizache (Vachellia farnesiana)</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="arboles">Cantidad de Árboles</label>
                            <input type="number" id="arboles" min="1" max="5000" placeholder="Ej. 15" required>
                        </div>
                        <div class="field">
                            <label for="sitio">Área / Espacio de Plantación</label>
                            <input type="text" id="sitio" placeholder="Ej. Perímetro escolar CBTa 35 / Área verde" required>
                        </div>
                        <div class="field">
                            <label for="responsable">Brigada o Responsable</label>
                            <input type="text" id="responsable" placeholder="Ej. Grupo 4° A / Chalchi Escobar E. G." required>
                        </div>
                        <button type="submit" class="btn-submit"><i class="fa-solid fa-floppy-disk"></i> Guardar en Bitácora</button>
                    </form>
                </div>

                <div class="log-box">
                    <div class="log-header">
                        <h2 class="serif"><i class="fa-solid fa-clipboard-list"></i> Historial de Jornadas (<span id="count-jornadas">0</span>)</h2>
                        <button type="button" class="btn-clear" onclick="limpiarTodo()"><i class="fa-solid fa-trash"></i> Vaciar Todo</button>
                    </div>

                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Especie</th>
                                    <th>Cant.</th>
                                    <th>Área / Responsable</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="tabla-body"></tbody>
                        </table>
                    </div>
                    <div id="empty-state" class="empty-msg">
                        <i class="fa-solid fa-seedling" style="font-size: 26px; color: #064e3b; margin-bottom: 8px; display: block;"></i>
                        Aún no hay jornadas registradas. Usa el formulario de la izquierda para documentar tu primera plantación.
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
        const STORAGE_KEY = 'raices_valle_reportes';

        function obtenerRegistros() {
            return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        }

        function guardarRegistros(lista) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(lista));
            renderizar();
        }

        function agregarRegistro(e) {
            e.preventDefault();
            const nuevo = {
                id: Date.now(),
                fecha: document.getElementById('fecha').value,
                especie: document.getElementById('especie').value,
                arboles: parseInt(document.getElementById('arboles').value, 10) || 0,
                sitio: document.getElementById('sitio').value.trim(),
                responsable: document.getElementById('responsable').value.trim()
            };

            const lista = obtenerRegistros();
            lista.unshift(nuevo);
            guardarRegistros(lista);
            e.target.reset();
            document.getElementById('fecha').valueAsDate = new Date();
        }

        function eliminarRegistro(id) {
            const lista = obtenerRegistros().filter(item => item.id !== id);
            guardarRegistros(lista);
        }

        function limpiarTodo() {
            if (obtenerRegistros().length === 0) return;
            if (confirm('¿Deseas borrar todos los registros de la bitácora?')) {
                localStorage.removeItem(STORAGE_KEY);
                renderizar();
            }
        }

        function renderizar() {
            const lista = obtenerRegistros();
            const tbody = document.getElementById('tabla-body');
            const empty = document.getElementById('empty-state');

            const totalArboles = lista.reduce((acc, item) => acc + (parseInt(item.arboles, 10) || 0), 0);

            document.getElementById('tot-arboles').textContent = totalArboles.toLocaleString('es-MX');
            document.getElementById('tot-co2').textContent = (totalArboles * 22).toLocaleString('es-MX') + ' kg';
            document.getElementById('tot-o2').textContent = (totalArboles * 118).toLocaleString('es-MX') + ' kg';
            document.getElementById('tot-agua').textContent = (totalArboles * 1200).toLocaleString('es-MX') + ' L';
            document.getElementById('count-jornadas').textContent = lista.length;

            tbody.innerHTML = '';
            if (lista.length === 0) {
                empty.style.display = 'block';
                return;
            }
            empty.style.display = 'none';

            lista.forEach(item => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${item.fecha}</strong></td>
                    <td>${item.especie}</td>
                    <td><strong>${item.arboles}</strong></td>
                    <td>
                        <div>${item.sitio}</div>
                        <small style="color:#57534e;">Por: ${item.responsable}</small>
                    </td>
                    <td>
                        <button class="btn-del" title="Eliminar registro" onclick="eliminarRegistro(${item.id})">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        }

        document.getElementById('fecha').valueAsDate = new Date();
        renderizar();
    </script>
</body>
</html>