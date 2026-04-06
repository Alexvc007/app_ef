<?php
use Cake\Core\Configure;
use Cake\Http\Exception\NotFoundException;

$this->disableAutoLayout();

if (!Configure::read('debug')) :
    throw new NotFoundException(
        'Please replace templates/Pages/home.php with your own version or re-enable debug mode.'
    );
endif;
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IoT Platform</title>
    <?= $this->Html->meta('icon') ?>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        /* ── Variables modo oscuro (default) ── */
        :root, [data-theme="dark"] {
            --bg-body:        #0d0f1a;
            --bg-surface:     #13152a;
            --bg-deep:        #0f1029;
            --border:         #1e2240;
            --border-hover:   #2e3260;
            --text-primary:   #f1f5f9;
            --text-secondary: #94a3b8;
            --text-muted:     #6b7280;
            --text-hint:      #4b5563;

            --btn-ghost-bg:      transparent;
            --btn-ghost-color:   #94a3b8;
            --btn-ghost-border:  #1e2240;
            --btn-ghost-hover:   #1a1d35;

            --btn-danger-bg:     #2d1515;
            --btn-danger-color:  #f87171;
            --btn-danger-border: #7f1d1d;
            --btn-danger-hover:  #3d1a1a;

            --msg-success-bg: #0a1f18; --msg-success-border: #0f3d2a; --msg-success-color: #4ade80;
            --msg-error-bg:   #2d1515; --msg-error-border:   #7f1d1d; --msg-error-color:   #f87171;
            --msg-warn-bg:    #1f1800; --msg-warn-border:    #5c3d00; --msg-warn-color:     #fbbf24;

            --badge-iot-bg:    #0a1f18; --badge-iot-color:   #1D9E75; --badge-iot-border:   #0f3d2a;
            --badge-user-bg:   #100f24; --badge-user-color:  #7c73e6; --badge-user-border:  #2a2660;

            --toggle-bg:      #1e2240;
            --toggle-icon:    '☀️';
            --toggle-label:   'Modo día';
        }

        /* ── Variables modo claro ── */
        [data-theme="light"] {
            --bg-body:        #f4f3f8;
            --bg-surface:     #ffffff;
            --bg-deep:        #f0effe;
            --border:         #e2e0ee;
            --border-hover:   #c5c2e8;
            --text-primary:   #111827;
            --text-secondary: #4b5563;
            --text-muted:     #6b7280;
            --text-hint:      #9ca3af;

            --btn-ghost-bg:      transparent;
            --btn-ghost-color:   #4b5563;
            --btn-ghost-border:  #d1d5db;
            --btn-ghost-hover:   #f3f4f6;

            --btn-danger-bg:     #fef2f2;
            --btn-danger-color:  #dc2626;
            --btn-danger-border: #fca5a5;
            --btn-danger-hover:  #fee2e2;

            --msg-success-bg: #f0fdf4; --msg-success-border: #86efac; --msg-success-color: #15803d;
            --msg-error-bg:   #fef2f2; --msg-error-border:   #fca5a5; --msg-error-color:   #dc2626;
            --msg-warn-bg:    #fffbeb; --msg-warn-border:    #fcd34d; --msg-warn-color:     #b45309;

            --badge-iot-bg:    #ecfdf5; --badge-iot-color:   #0F6E56; --badge-iot-border:   #6ee7b7;
            --badge-user-bg:   #ede9fe; --badge-user-color:  #534AB7; --badge-user-border:  #c4b5fd;

            --toggle-bg:      #e0e7ff;
            --toggle-icon:    '🌙';
            --toggle-label:   'Modo noche';
        }

        body {
            background: var(--bg-body);
            font-family: 'DM Sans', sans-serif;
            color: var(--text-primary);
            min-height: 100vh;
            transition: background .3s, color .3s;
        }

        /* ── Topbar ── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.1rem 2rem;
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
            transition: background .3s, border-color .3s;
        }

        .brand { display: flex; align-items: center; gap: 12px; }

        .logo {
            width: 42px; height: 42px;
            border-radius: 10px;
            background: linear-gradient(135deg, #534AB7, #1D9E75);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .logo svg { width: 22px; height: 22px; stroke: white; fill: none; stroke-width: 2; }

        .brand-name {
            font-family: 'Syne', sans-serif;
            font-size: 1.2rem; font-weight: 700;
            color: var(--text-primary);
            transition: color .3s;
        }
        .brand-sub { font-size: .75rem; color: var(--text-muted); margin-top: 1px; transition: color .3s; }

        .pulse {
            display: inline-block; width: 8px; height: 8px;
            border-radius: 50%; background: #1D9E75;
            margin-right: 5px;
            animation: pulse 2s infinite;
        }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.3} }

        .nav-btns { display: flex; align-items: center; gap: .6rem; flex-wrap: wrap; }

        /* ── Botón toggle tema ── */
        .btn-theme {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: .55rem 1rem;
            border-radius: 8px;
            font-size: .875rem;
            font-weight: 500;
            cursor: pointer;
            border: 1px solid var(--toggle-bg);
            background: var(--toggle-bg);
            color: var(--text-secondary);
            font-family: 'DM Sans', sans-serif;
            transition: all .2s;
            white-space: nowrap;
        }
        .btn-theme:hover { opacity: .8; }
        .btn-theme .theme-icon { font-size: 15px; line-height: 1; }
        .btn-theme .theme-label { font-size: .8rem; }

        /* ── Botones ── */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: .55rem 1rem; border-radius: 8px;
            font-size: .875rem; font-weight: 500;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: background .2s, color .2s, border-color .2s;
            text-decoration: none;
        }
        .btn svg { width: 15px; height: 15px; fill: none; stroke: currentColor; stroke-width: 2; flex-shrink: 0; }

        .btn-ghost {
            background: var(--btn-ghost-bg);
            color: var(--btn-ghost-color);
            border: 1px solid var(--btn-ghost-border);
        }
        .btn-ghost:hover { background: var(--btn-ghost-hover); color: var(--text-primary); }

        .btn-danger {
            background: var(--btn-danger-bg);
            color: var(--btn-danger-color);
            border: 1px solid var(--btn-danger-border);
        }
        .btn-danger:hover { background: var(--btn-danger-hover); }

        /* ── Contenido ── */
        .content {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Flash */
        .message { padding: 1rem 1.5rem; border-radius: 10px; margin-bottom: 1.5rem; font-size: .9rem; }
        .message.success { background: var(--msg-success-bg); border: 1px solid var(--msg-success-border); color: var(--msg-success-color); }
        .message.error   { background: var(--msg-error-bg);   border: 1px solid var(--msg-error-border);   color: var(--msg-error-color); }
        .message.warning { background: var(--msg-warn-bg);    border: 1px solid var(--msg-warn-border);    color: var(--msg-warn-color); }

        /* ── Hero ── */
        .hero {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 2rem;
            transition: background .3s, border-color .3s;
        }

        .hero-icon {
            width: 72px; height: 72px; flex-shrink: 0;
            border-radius: 16px;
            background: var(--bg-deep);
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            transition: background .3s, border-color .3s;
        }
        .hero-icon svg { width: 36px; height: 36px; stroke: #534AB7; fill: none; stroke-width: 1.5; }

        .hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: 1.7rem; font-weight: 800;
            color: var(--text-primary);
            margin-bottom: .5rem;
            transition: color .3s;
        }
        .hero p { color: var(--text-muted); font-size: .9rem; line-height: 1.7; transition: color .3s; }

        /* ── Grid nav ── */
        .grid2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .nav-card {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.75rem;
            cursor: pointer;
            transition: border-color .2s, transform .2s, background .3s;
            text-decoration: none;
            display: block;
        }
        .nav-card:hover { transform: translateY(-3px); border-color: var(--border-hover); }
        .nc-iot:hover  { border-color: #1D9E75 !important; }
        .nc-users:hover { border-color: #534AB7 !important; }

        .nav-card-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            background: var(--bg-deep);
            border: 1px solid var(--border);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1.1rem;
            transition: background .3s, border-color .3s;
        }
        .nav-card-icon svg { width: 24px; height: 24px; stroke-width: 1.8; fill: none; }
        .nc-iot  .nav-card-icon svg { stroke: #1D9E75; }
        .nc-users .nav-card-icon svg { stroke: #7c73e6; }

        .nav-card h3 {
            font-family: 'Syne', sans-serif;
            font-size: 1.05rem; font-weight: 700;
            color: var(--text-primary);
            margin-bottom: .35rem;
            transition: color .3s;
        }
        .nav-card p { font-size: .85rem; color: var(--text-muted); line-height: 1.6; transition: color .3s; }

        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            margin-top: 1rem; padding: .3rem .8rem;
            border-radius: 6px; font-size: .78rem; font-weight: 500;
            transition: background .3s, color .3s, border-color .3s;
        }
        .badge svg { width: 12px; height: 12px; fill: none; stroke: currentColor; stroke-width: 2.5; }

        .nc-iot  .badge { background: var(--badge-iot-bg);  color: var(--badge-iot-color);  border: 1px solid var(--badge-iot-border); }
        .nc-users .badge { background: var(--badge-user-bg); color: var(--badge-user-color); border: 1px solid var(--badge-user-border); }

        /* ── Stats ── */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        .stat {
            background: var(--bg-surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.4rem;
            transition: background .3s, border-color .3s;
        }
        .stat .lbl {
            font-size: .75rem; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: .05em;
            margin-bottom: .5rem; transition: color .3s;
        }
        .stat .val {
            font-family: 'Syne', sans-serif;
            font-size: 1.8rem; font-weight: 700;
        }
        .stat .hint { font-size: .78rem; color: var(--text-hint); margin-top: .3rem; transition: color .3s; }

        .v-green  { color: #1D9E75; }
        .v-purple { color: #7c73e6; }
        .v-amber  { color: #EF9F27; }

        /* ── Divider ── */
        .topbar-divider {
            width: 1px; height: 22px;
            background: var(--border);
            flex-shrink: 0;
        }

        /* ── Responsive ── */
        @media (max-width: 640px) {
            .grid2 { grid-template-columns: 1fr; }
            .stats { grid-template-columns: 1fr; }
            .hero  { flex-direction: column; text-align: center; }
            .btn-theme .theme-label { display: none; }
        }
    </style>
</head>
<body>

<!-- ── TOPBAR ── -->
<div class="topbar">
    <div class="brand">
        <div class="logo">
            <svg viewBox="0 0 24 24">
                <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                <path d="M2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
        </div>
        <div>
            <div class="brand-name">IoT Platform</div>
            <div class="brand-sub"><span class="pulse"></span>Sistema activo</div>
        </div>
    </div>

    <div class="nav-btns">

        <!-- Toggle tema -->
        <button class="btn-theme" id="themeToggle" onclick="toggleTheme()" title="Cambiar tema">
            <span class="theme-icon" id="themeIcon">☀️</span>
            <span class="theme-label" id="themeLabel">Modo día</span>
        </button>

        <div class="topbar-divider"></div>

        <?= $this->Html->link(
            '<svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg> Inicio',
            '/',
            ['class' => 'btn btn-ghost', 'escape' => false]
        ) ?>

        <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'logout']]) ?>
        <button type="submit" class="btn btn-danger">
            <svg viewBox="0 0 24 24">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            Cerrar sesión
        </button>
        <?= $this->Form->end() ?>

    </div>
</div>

<!-- ── CONTENIDO ── -->
<div class="content">

    <?= $this->Flash->render() ?>

    <!-- Hero -->
    <div class="hero">
        <div class="hero-icon">
            <svg viewBox="0 0 24 24">
                <rect x="2" y="3" width="20" height="14" rx="2"/>
                <path d="M8 21h8M12 17v4"/>
                <circle cx="7"  cy="10" r="1.2" fill="#534AB7" stroke="none"/>
                <circle cx="12" cy="10" r="1.2" fill="#1D9E75" stroke="none"/>
                <circle cx="17" cy="10" r="1.2" fill="#EF9F27" stroke="none"/>
            </svg>
        </div>
        <div>
            <h1>Panel de Control IoT</h1>
            <p>Gestiona dispositivos conectados y usuarios del sistema desde un solo lugar.<br>
               Monitorea el estado de tu infraestructura en tiempo real.</p>
        </div>
    </div>

    <!-- Navegación principal -->
    <div class="grid2">

        <?= $this->Html->link(
            '<div class="nav-card-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="2" y="7" width="20" height="14" rx="2"/>
                    <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    <line x1="12" y1="12" x2="12" y2="16"/>
                    <line x1="10" y1="14" x2="14" y2="14"/>
                </svg>
            </div>
            <h3>Dispositivos IoT</h3>
            <p>Administra, registra y monitorea todos los dispositivos conectados a la red.</p>
            <span class="badge">
                <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                Gestionar dispositivos
            </span>',
            ['controller' => 'Dispositivosiot', 'action' => 'index'],
            ['class' => 'nav-card nc-iot', 'escape' => false]
        ) ?>

        <?= $this->Html->link(
            '<div class="nav-card-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <h3>Usuarios</h3>
            <p>Gestiona cuentas, permisos y accesos de los usuarios del sistema.</p>
            <span class="badge">
                <svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                Gestionar usuarios
            </span>',
            ['controller' => 'Users', 'action' => 'index'],
            ['class' => 'nav-card nc-users', 'escape' => false]
        ) ?>

    </div>

    <!-- Estadísticas -->
    <div class="stats">
        <div class="stat">
            <div class="lbl">Dispositivos activos</div>
            <div class="val v-green"><?= isset($totalDispositivos) ? h($totalDispositivos) : '—' ?></div>
            <div class="hint">En la red ahora</div>
        </div>
        <div class="stat">
            <div class="lbl">Usuarios registrados</div>
            <div class="val v-purple"><?= isset($totalUsuarios) ? h($totalUsuarios) : '—' ?></div>
            <div class="hint">Cuentas activas</div>
        </div>
        <div class="stat">
            <div class="lbl">Alertas pendientes</div>
            <div class="val v-amber">0</div>
            <div class="hint">Sin incidencias</div>
        </div>
    </div>

</div>

<script>
    const STORAGE_KEY = 'iot-theme';

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        const icon  = document.getElementById('themeIcon');
        const label = document.getElementById('themeLabel');
        if (theme === 'dark') {
            icon.textContent  = '☀️';
            label.textContent = 'Modo día';
        } else {
            icon.textContent  = '🌙';
            label.textContent = 'Modo noche';
        }
        localStorage.setItem(STORAGE_KEY, theme);
    }

    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme') || 'dark';
        applyTheme(current === 'dark' ? 'light' : 'dark');
    }

    // Restaurar preferencia guardada al cargar
    (function () {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (saved) applyTheme(saved);
    })();
</script>

</body>
</html>