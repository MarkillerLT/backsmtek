<x-app-layout>
    <style>
        body {
            overflow: hidden; /* evita doble scroll */
        }
        .admin-wrapper {
            display: flex;
            height: 100vh;
            overflow: hidden;
            background-color: var(--bg-body);
        }
       .admin-sidebar {
            width: 26rem;
            flex-shrink: 0;
            background-color: var(--bg-nav);
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-lg);
            z-index: 50;
            transition: width var(--transition), background-color var(--transition);
            overflow: hidden;
        }

        .sidebar-logo {
            padding: 2.4rem 2rem 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-logo .logo-placeholder {
            height: 6rem;
            width: 100%;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: rgba(255,255,255,0.9);
        }

        .sidebar-nav {
            flex: 1;
            padding: 2rem 0;
            overflow-y: auto;
            scrollbar-width: none;
        }

        .sidebar-nav::-webkit-scrollbar { display: none; }

        .sidebar-label {
            font-size: 1.05rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.35);
            padding: 0 2rem 1rem;
            margin-top: 1rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 1.4rem;
            padding: 1.3rem 2rem;
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            font-size: 1.45rem;
            font-weight: 500;
            transition: background-color var(--transition), color var(--transition), padding-left var(--transition);
            border-left: 3px solid transparent;
            position: relative;
        }

        .sidebar-link .s-icon {
            font-size: 1.8rem;
            width: 2.4rem;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-link:hover {
            background-color: rgba(255,255,255,0.07);
            color: var(--blanco);
            padding-left: 2.6rem;
        }

        .sidebar-link.activo {
            background-color: rgba(33, 150, 186, 0.2);
            color: var(--blanco);
            border-left-color: var(--AzulSmtek);
            font-weight: 700;
        }

        .sidebar-link.activo .s-icon {
            color: var(--AzulSmtek);
        }

        .s-badge {
            margin-left: auto;
            background-color: var(--acentos);
            color: #1a2a38;
            font-size: 1.1rem;
            font-weight: 800;
            padding: 0.2rem 0.8rem;
            border-radius: 2rem;
            min-width: 2.2rem;
            text-align: center;
        }

        .sidebar-footer {
            padding: 1.8rem 2rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-footer .sidebar-link {
            border-radius: var(--radius-sm);
            padding: 1.2rem 1.6rem;
            border-left: none;
            color: rgba(255,100,100,0.8);
        }

        .sidebar-footer .sidebar-link:hover {
            background-color: rgba(226, 75, 74, 0.12);
            color: #ff7070;
            padding-left: 1.6rem;
        }

        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .admin-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 3rem;
            height: 7rem;
            background-color: var(--bg-header);
            box-shadow: var(--shadow-sm);
            flex-shrink: 0;
            z-index: 40;
            gap: 2rem;
            transition: background-color var(--transition);
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 1.4rem;
            flex-shrink: 0;
        }

        .topbar-avatar {
            width: 4.2rem;
            height: 4.2rem;
            border-radius: 50%;
            object-fit: cover;
            border: 2.5px solid var(--AzulSmtek);
            box-shadow: var(--shadow-sm);
            background-color: var(--AzulClaro);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: var(--AzulOscuro);
            font-weight: 700;
            overflow: hidden;
            flex-shrink: 0;
        }

        .topbar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .topbar-username {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-heading);
        }

        .topbar-role {
            font-size: 1.2rem;
            color: var(--text-muted);
            font-weight: 400;
        }

        .topbar-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--text-heading);
            letter-spacing: 0.02em;
            text-align: center;
            flex: 1;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 1.6rem;
            flex-shrink: 0;
        }

        .topbar-logout {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.9rem 1.8rem;
            background-color: rgba(226, 75, 74, 0.1);
            border: 1px solid rgba(226, 75, 74, 0.25);
            color: var(--error);
            border-radius: var(--radius-sm);
            font-size: 1.4rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background-color var(--transition), transform var(--transition);
            font-family: "Inter", sans-serif;
        }

        .topbar-logout:hover {
            background-color: rgba(226, 75, 74, 0.2);
            transform: translateY(-1px);
        }

        .admin-content {
            flex: 1;
            overflow-y: auto;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            gap: 2.8rem;
        }

        /* ══════════════════════════════════════════════════
           TARJETAS KPI
        ══════════════════════════════════════════════════ */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(22rem, 1fr));
            gap: 2rem;
        }

        .kpi-card {
            background-color: var(--bg-section);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            padding: 2.2rem 2.4rem;
            display: flex;
            align-items: center;
            gap: 1.8rem;
            border: 1px solid var(--border-color);
            transition: box-shadow var(--transition), transform var(--transition), background-color var(--transition);
        }

        .kpi-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .kpi-icon {
            width: 5.4rem;
            height: 5.4rem;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            flex-shrink: 0;
        }

        .kpi-icon.azul    { background-color: var(--AzulClaro); }
        .kpi-icon.verde   { background-color: rgba(29,158,117,0.12); }
        .kpi-icon.amarillo{ background-color: rgba(240,165,0,0.12); }
        .kpi-icon.rojo    { background-color: rgba(226,75,74,0.1); }

        body.dark-mode .kpi-icon.azul     { background-color: rgba(33,150,186,0.15); }
        body.dark-mode .kpi-icon.verde    { background-color: rgba(29,158,117,0.18); }
        body.dark-mode .kpi-icon.amarillo { background-color: rgba(240,165,0,0.15); }
        body.dark-mode .kpi-icon.rojo     { background-color: rgba(226,75,74,0.15); }

        .kpi-valor {
            font-size: 2.6rem;
            font-weight: 800;
            color: var(--text-heading);
            line-height: 1;
            margin-bottom: 0.4rem;
        }

        .kpi-label {
            font-size: 1.3rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .kpi-delta {
            font-size: 1.2rem;
            font-weight: 700;
            margin-top: 0.4rem;
        }

        .kpi-delta.up   { color: var(--contrastes); }
        .kpi-delta.down { color: var(--error); }

        /* ══════════════════════════════════════════════════
           FILA DE GRÁFICAS (dona + barras, lado a lado)
        ══════════════════════════════════════════════════ */
        .dashboard-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(36rem, 1fr));
            gap: 2.4rem;
            align-items: stretch;
        }

        .panel {
            background-color: var(--bg-section);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            overflow: hidden;
            transition: background-color var(--transition), box-shadow var(--transition);
            display: flex;
            flex-direction: column;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 2rem 2.4rem;
            border-bottom: 1px solid var(--border-color);
        }

        .panel-title {
            font-size: 1.7rem;
            font-weight: 800;
            color: var(--text-heading);
            margin: 0;
        }

        .panel-subtitle {
            font-size: 1.3rem;
            color: var(--text-muted);
            margin: 0.3rem 0 0;
        }

        .panel-badge {
            font-size: 1.2rem;
            font-weight: 700;
            padding: 0.4rem 1.2rem;
            border-radius: 2rem;
            background-color: var(--AzulClaro);
            color: var(--AzulOscuro);
        }

        body.dark-mode .panel-badge {
            background-color: rgba(33,150,186,0.2);
            color: var(--AzulSmtek);
        }

        .panel-body {
            padding: 2.4rem;
            flex: 1;
        }

        /* ── Dona: cotizaciones ── */
        .chart-doughnut-wrap {
            display: flex;
            align-items: center;
            gap: 2.4rem;
            flex-wrap: wrap;
            height: 100%;
        }
        .chart-doughnut-canvas {
            position: relative;
            width: 18rem;
            height: 18rem;
            flex-shrink: 0;
        }
        .chart-doughnut-legend {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
            flex: 1;
            min-width: 14rem;
        }
        .chart-doughnut-legend .legend-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--text-heading);
            padding: 1rem 1.4rem;
            border-radius: var(--radius-sm);
            background-color: var(--bg-section-alt);
            transition: background-color var(--transition);
        }
        .chart-doughnut-legend .legend-label {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .chart-doughnut-legend .legend-dot {
            width: 1.3rem;
            height: 1.3rem;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .chart-doughnut-legend .legend-value {
            font-size: 1.5rem;
            font-weight: 800;
        }

        /* ── Barras: productos por clasificación ── */
        .clasif-panel-body {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            height: 100%;
        }

        .clasif-chart-wrap {
            position: relative;
            width: 100%;
            flex: 1;
            min-height: 18rem;
        }

        .clasif-resumen {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr));
            gap: 1rem;
            padding-top: 1.6rem;
            border-top: 1px solid var(--border-color);
        }

        .clasif-chip {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            padding: 1.2rem 1.4rem;
            background-color: var(--bg-section-alt);
            border-radius: var(--radius-sm);
            border: 1px solid var(--border-color);
            transition: background-color var(--transition), transform var(--transition), box-shadow var(--transition);
        }

        .clasif-chip:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .clasif-chip-label {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: capitalize;
        }

        .clasif-chip-dot {
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .clasif-chip-valor {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-heading);
            line-height: 1;
        }

        .clasif-chip-dot.turck   { background-color: var(--AzulSmtek); }
        .clasif-chip-dot.banner  { background-color: var(--acentos); }
        .clasif-chip-dot.kubler  { background-color: var(--contrastes); }
        .clasif-chip-dot.puls    { background-color: var(--AzulOscuro); }
        .clasif-chip-dot.otros   { background-color: var(--GrisSmtek); }

        body.dark-mode .clasif-chip {
            background-color: var(--bg-section);
            border-color: var(--border-color);
        }

        body.dark-mode .clasif-chip:hover {
            background-color: rgba(33, 150, 186, 0.08);
        }

        /* ── Lista de movimientos (se mantiene por si la reutilizas) ── */
        .mov-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .mov-item {
            display: flex;
            align-items: center;
            gap: 1.4rem;
            padding: 1.6rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .mov-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .mov-icon {
            width: 4rem;
            height: 4rem;
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            flex-shrink: 0;
        }

        .mov-icon.ingreso { background-color: rgba(29,158,117,0.12); }
        .mov-icon.egreso  { background-color: rgba(226,75,74,0.10); }
        .mov-icon.cotiz   { background-color: rgba(240,165,0,0.12); }
        .mov-icon.usuario { background-color: var(--AzulClaro); }

        body.dark-mode .mov-icon.ingreso { background-color: rgba(29,158,117,0.2); }
        body.dark-mode .mov-icon.egreso  { background-color: rgba(226,75,74,0.18); }
        body.dark-mode .mov-icon.cotiz   { background-color: rgba(240,165,0,0.15); }
        body.dark-mode .mov-icon.usuario { background-color: rgba(33,150,186,0.18); }

        .mov-info { flex: 1; min-width: 0; }

        .mov-desc {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--text-heading);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mov-fecha {
            font-size: 1.2rem;
            color: var(--text-muted);
            margin-top: 0.2rem;
        }

        .mov-monto { font-size: 1.5rem; font-weight: 800; flex-shrink: 0; }
        .mov-monto.pos { color: var(--contrastes); }
        .mov-monto.neg { color: var(--error); }
        .mov-monto.neu { color: var(--AzulSmtek); }

        /* ══════════════════════════════════════════════════
           RESPONSIVE
        ══════════════════════════════════════════════════ */
        @media (max-width: 1200px) {
            .kpi-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 960px) {
            .dashboard-row {
                grid-template-columns: 1fr;
            }
            .chart-doughnut-wrap {
                flex-direction: column;
                align-items: stretch;
            }
            .chart-doughnut-canvas {
                width: 100%;
                max-width: 22rem;
                margin: 0 auto;
            }
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                position: fixed;
                left: -26rem;
                height: 100%;
                z-index: 200;
                transition: left var(--transition);
            }
            .admin-sidebar.abierto { left: 0; }
            .admin-topbar { padding: 0 2rem; }
            .admin-content { padding: 2rem; }
            .topbar-title { display: none; }
            .sidebar-toggle-btn { display: flex !important; }
            .clasif-chart-wrap { min-height: 20rem; }
        }

        @media (max-width: 480px) {
            .kpi-grid {
                grid-template-columns: 1fr;
            }
            .topbar-logout span { display: none; }
            .clasif-resumen {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .sidebar-toggle-btn {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            flex-direction: column;
            gap: 0.5rem;
            padding: 0.5rem;
        }

        .sidebar-toggle-btn span {
            display: block;
            width: 2.2rem;
            height: 0.2rem;
            background-color: var(--text-heading);
            border-radius: 2px;
            transition: transform var(--transition), opacity var(--transition);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 150;
            backdrop-filter: blur(2px);
        }

        .sidebar-overlay.activo { display: block; }
    </style>

    <x-admin.layout
        title="Dashboard"
        :cotizacionesPendientes="$cotizacionesPendientes ?? 0"
    >
        {{-- ── KPI Cards ───────────────────────────────────────── --}}
        <div class="kpi-grid">
            @can('acceder', 'productos')
            <div class="kpi-card">
                <div class="kpi-icon azul">
                <span class="s-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><title xmlns="">box-broken</title><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="M21.984 10c-.037-1.311-.161-2.147-.581-2.86c-.598-1.015-1.674-1.58-3.825-2.708l-2-1.05C13.822 2.461 12.944 2 12 2s-1.822.46-3.578 1.382l-2 1.05C4.271 5.56 3.195 6.125 2.597 7.14C2 8.154 2 9.417 2 11.942v.117c0 2.524 0 3.787.597 4.801c.598 1.015 1.674 1.58 3.825 2.709l2 1.049C10.178 21.539 11.056 22 12 22s1.822-.46 3.578-1.382l2-1.05c2.151-1.129 3.227-1.693 3.825-2.708c.42-.713.544-1.549.581-2.86M21 7.5l-4 2M12 12L3 7.5m9 4.5v9.5m0-9.5l4.5-2.25l.5-.25m0 0V13m0-3.5l-9.5-5"/>
                </svg>
            </span>

                </div>
                <div class="kpi-info">
                    <div class="kpi-valor">{{ $productos }}</div>
                    <div class="kpi-label">Productos Registrados</div>
                </div>
            </div>
            @endcan
            @can('acceder', 'postulaciones')
            <div class="kpi-card">
            <div class="kpi-icon verde">
            <span class="s-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><title xmlns="">user-search</title><path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0-8 0M6 21v-2a4 4 0 0 1 4-4h1.5m3.5 3a3 3 0 1 0 6 0a3 3 0 1 0-6 0m5.2 2.2L22 22"/>
                </svg>
            </span>
                </div>
                <div class="kpi-info">
                    <div class="kpi-valor">{{ $postulantes }}</div>
                    <div class="kpi-label">Postulantes Activos</div>
                </div>
            </div>
            @endcan
            @can('acceder', 'cotizaciones')
            <div class="kpi-card">
                <div class="kpi-icon amarillo">
                <span class="s-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 2048 2048"><title xmlns="">company-directory</title><path fill="currentColor" d="M1920 0v2048H256v-254H128v-128h128v-257H128v-128h128V769H128V641h128V385H128V257h128V0zm-128 128H384v1792h1408zm-128 384h-640V384h640zm0 256h-640V640h640zm-960 892q-39 0-73-14t-60-40t-40-60t-15-74q0-39 14-73t40-59t60-41t74-15q39 0 73 15t59 40t41 60t15 73q0 39-15 73t-40 60t-60 40t-73 15m0-256q-29 0-48 19t-20 49q0 29 19 48t49 20q29 0 48-19t20-49q0-29-19-48t-49-20m0-640q-39 0-73-14t-60-40t-40-60t-15-74q0-39 14-73t40-59t60-41t74-15q39 0 73 15t59 40t41 60t15 73q0 39-15 73t-40 60t-60 40t-73 15m0-256q-29 0-48 19t-20 49q0 29 19 48t49 20q29 0 48-19t20-49q0-29-19-48t-49-20m960 900h-640v-128h640zm0 256h-640v-128h640z"/>
                </svg>
            </span>


                </div>
                <div class="kpi-info">
                    <div class="kpi-valor">{{ $cotizacionesRespondidas }}</div>
                    <div class="kpi-label">Cotizaciones respondidas</div>
                </div>
            </div>
            @endcan
            @can('acceder', 'usuarios')
            <div class="kpi-card">
                <div class="kpi-icon rojo">
<span class="s-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><title xmlns="">users</title><path fill="currentColor" d="M10 4a4 4 0 1 0 0 8a4 4 0 0 0 0-8M4 8a6 6 0 1 1 12 0A6 6 0 0 1 4 8m12.828-4.243a1 1 0 0 1 1.415 0a6 6 0 0 1 0 8.486a1 1 0 1 1-1.415-1.415a4 4 0 0 0 0-5.656a1 1 0 0 1 0-1.415m.702 13a1 1 0 0 1 1.212-.727c1.328.332 2.169 1.18 2.652 2.148c.468.935.606 1.98.606 2.822a1 1 0 1 1-2 0c0-.657-.112-1.363-.394-1.928c-.267-.533-.677-.934-1.349-1.102a1 1 0 0 1-.727-1.212zM6.5 18C5.24 18 4 19.213 4 21a1 1 0 1 1-2 0c0-2.632 1.893-5 4.5-5h7c2.607 0 4.5 2.368 4.5 5a1 1 0 1 1-2 0c0-1.787-1.24-3-2.5-3z"/>
                </svg>
            </span>
                </div>
                <div class="kpi-info">
                    <div class="kpi-valor">{{ $user }}</div>
                    <div class="kpi-label">Usuarios registrados</div>
                </div>
            </div>
            @endcan
        </div>

        {{-- Dashboard: dona (cotizaciones) + barras (clasificación) lado a lado --}}
        <div class="dashboard-row">
            @can('acceder', 'cotizaciones')
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3 class="panel-title">Estado de las cotizaciones</h3>
                        <p class="panel-subtitle">Distribución actual por estatus</p>
                    </div>
                    <span class="panel-badge">{{ $pendientes + $enProceso + $respondidas }} total</span>
                </div>
                <div class="panel-body">
                    <div class="chart-doughnut-wrap">
                        <div class="chart-doughnut-canvas">
                            <canvas id="cotizacionesChart"></canvas>
                        </div>
                        <div class="chart-doughnut-legend" id="cotizacionesLegend"></div>
                    </div>
                </div>
            </div>

            @endcan

            @can('acceder', 'productos')
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h3 class="panel-title">Productos</h3>
                        <p class="panel-subtitle">Totales registrados por marca</p>
                    </div>
                    <span class="panel-badge">{{ $clasifData->sum() }} total</span>
                </div>
                <div class="panel-body clasif-panel-body">
                    <div class="clasif-chart-wrap">
                        <canvas id="clasificacionChart"></canvas>
                    </div>
                    <div class="clasif-resumen">
                        @foreach ($clasifData as $clave => $valor)
                            <div class="clasif-chip">
                                <span class="clasif-chip-label">
                                    <span class="clasif-chip-dot {{ strtolower($clave) }}"></span>
                                    {{ $clave }}
                                </span>
                                <span class="clasif-chip-valor">{{ $valor }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endcan
        </div>
    </x-admin.layout>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ── Gráfica de dona: estado de cotizaciones ──
        (function () {
            const dataValues = [
                {{ $pendientes }},
                {{ $enProceso }},
                {{ $respondidas }}
            ];
            const labels = ['Pendientes', 'En proceso', 'Respondidas'];
            const colorVars = ['--acentos', '--AzulSmtek', '--contrastes'];

            function buildColors() {
                const cs = getComputedStyle(document.body);
                return colorVars.map(v => cs.getPropertyValue(v).trim());
            }

            function buildLegend(colors) {
                const legendEl = document.getElementById('cotizacionesLegend');
                legendEl.innerHTML = labels.map((label, i) => `
                    <div class="legend-item">
                        <span class="legend-label">
                            <span class="legend-dot" style="background-color:${colors[i]}"></span>
                            ${label}
                        </span>
                        <span class="legend-value" style="color:${colors[i]}">${dataValues[i]}</span>
                    </div>
                `).join('');
            }

            const ctx = document.getElementById('cotizacionesChart');
            if (!ctx) return; // el rol no ve cotizaciones
            let chart;

            function renderChart() {
                const colors = buildColors();
                const cs = getComputedStyle(document.body);
                const textColor = cs.getPropertyValue('--text-muted').trim();
                const borderColor = cs.getPropertyValue('--bg-section').trim();

                if (chart) chart.destroy();

                chart = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: dataValues,
                            backgroundColor: colors,
                            borderColor: borderColor,
                            borderWidth: 3,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: cs.getPropertyValue('--bg-section').trim(),
                                titleColor: cs.getPropertyValue('--text-heading').trim(),
                                bodyColor: textColor,
                                borderColor: cs.getPropertyValue('--border-color').trim(),
                                borderWidth: 1
                            }
                        }
                    }
                });

                buildLegend(colors);
            }

            renderChart();

            const observer = new MutationObserver(() => renderChart());
            observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });
        })();

        // ── Gráfica de barras: productos por clasificación ──
        (function () {
            const clasifLabels = @json($clasifData->keys());
            const clasifValues = @json($clasifData->values());

            const colorMap = {
                turck:  '--AzulSmtek',
                banner: '--acentos',
                kubler: '--contrastes',
                Puls:   '--AzulOscuro',
                otros:  '--GrisSmtek'
            };

            function buildColors() {
                const cs = getComputedStyle(document.body);
                return clasifLabels.map(label => cs.getPropertyValue(colorMap[label] || '--AzulSmtek').trim());
            }

            const ctx = document.getElementById('clasificacionChart');
            if (!ctx) return; // el rol no ve productos
            let clasifChart;

            function renderClasifChart() {
                const cs = getComputedStyle(document.body);
                const colors = buildColors();
                // Usamos --text-heading en ambos ejes: es el mismo tono de alto
                // contraste que ya usa el resto del dashboard, así se lee bien
                // tanto en modo claro como oscuro.
                const labelColor = cs.getPropertyValue('--text-heading').trim();
                const gridColor = cs.getPropertyValue('--border-color').trim();
                const sectionBg = cs.getPropertyValue('--bg-section').trim();

                if (clasifChart) clasifChart.destroy();

                clasifChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: clasifLabels,
                        datasets: [{
                            label: 'Productos',
                            data: clasifValues,
                            backgroundColor: colors,
                            borderRadius: 6,
                            barThickness: 22,
                            maxBarThickness: 28
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: sectionBg,
                                titleColor: labelColor,
                                bodyColor: labelColor,
                                borderColor: gridColor,
                                borderWidth: 1,
                                callbacks: {
                                    label: (ctxItem) => ` ${ctxItem.parsed.x} producto(s)`
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    color: labelColor,
                                    precision: 0,
                                    font: { weight: 600 }
                                },
                                grid: { color: gridColor }
                            },
                            y: {
                                ticks: {
                                    color: labelColor,
                                    font: { weight: 700 }
                                },
                                grid: { display: false }
                            }
                        }
                    }
                });
            }

            renderClasifChart();

            const observerClasif = new MutationObserver(() => renderClasifChart());
            observerClasif.observe(document.body, { attributes: true, attributeFilter: ['class'] });
        })();
    </script>
</x-app-layout>
