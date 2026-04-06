<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Dispositivosiot> $dispositivosiot
 */
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { font-size: clamp(12px, 1.1vw, 20px); }

body {
    background: #f4f3f8;
    font-family: 'DM Sans', sans-serif;
    color: #111;
}

/* ── Topbar ── */
.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 2rem;
    background: #fff;
    border-bottom: 1px solid #eee;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 1px 6px rgba(0,0,0,0.05);
    gap: 1rem;
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.topbar-logo {
    width: 44px; height: 44px;
    border-radius: 11px;
    background: linear-gradient(135deg, #1D9E75, #534AB7);
    display: flex; align-items: center; justify-content: center;
}
.topbar-logo svg { width: 22px; height: 22px; fill: none; stroke: white; stroke-width: 2; }

.topbar-title {
    font-family: 'Syne', sans-serif;
    font-size: 1.25rem;
    font-weight: 700;
    color: #111;
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: .6rem;
    flex-wrap: wrap;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: .6rem 1rem;
    border-radius: 9px;
    background: #f4f3f8;
    border: 1px solid #e2e0ee;
    color: #534AB7;
    font-size: .9rem;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    text-decoration: none;
    transition: background .2s;
}
.btn-back:hover { background: #eeedfc; }
.btn-back svg { width: 15px; height: 15px; fill: none; stroke: #534AB7; stroke-width: 2.5; }

.btn-new {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: .6rem 1rem;
    border-radius: 9px;
    background: #1D9E75;
    color: #fff;
    font-size: .9rem;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    text-decoration: none;
    transition: background .2s;
}
.btn-new:hover { background: #0F6E56; color: #fff; }
.btn-new svg { width: 15px; height: 15px; fill: none; stroke: white; stroke-width: 2.5; }

.btn-logout {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: .6rem 1rem;
    border-radius: 9px;
    background: #fcebeb;
    border: 1px solid #f09595;
    color: #a32d2d;
    font-size: .9rem;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: background .2s;
}
.btn-logout:hover { background: #f7c1c1; }
.btn-logout svg { width: 15px; height: 15px; fill: none; stroke: #a32d2d; stroke-width: 2.5; }

.topbar-divider {
    width: 1px;
    height: 24px;
    background: #eee;
    flex-shrink: 0;
}

/* ── Contenido ── */
.main-content {
    padding: 2rem;
    max-width: 1300px;
    margin: 0 auto;
}

/* ── Stats ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: #fff;
    border-radius: 14px;
    padding: 1.4rem 1.5rem;
    border: 1px solid #eee;
}

.stat-card .label {
    font-size: .8rem;
    font-weight: 500;
    color: #999;
    text-transform: uppercase;
    letter-spacing: .04em;
    margin-bottom: .4rem;
}

.stat-card .value {
    font-family: 'Syne', sans-serif;
    font-size: 1.9rem;
    font-weight: 700;
    color: #111;
}
.stat-card .value.teal   { color: #1D9E75; }
.stat-card .value.purple { color: #534AB7; }

/* ── Tabla ── */
.table-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #eee;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}

.table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid #f0f0f0;
}

.table-header h3 {
    font-family: 'Syne', sans-serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: #111;
}

.table-responsive { overflow-x: auto; }

table { width: 100%; border-collapse: collapse; font-size: .95rem; }

thead tr { background: #fafafa; }

th {
    padding: .7rem 1.2rem;
    text-align: left;
    font-size: .8rem;
    font-weight: 500;
    color: #999;
    text-transform: uppercase;
    letter-spacing: .04em;
    border-bottom: 1px solid #f0f0f0;
}
th a { color: inherit; text-decoration: none; }
th a:hover { color: #1D9E75; }

td {
    padding: .8rem 1.2rem;
    border-bottom: 1px solid #f5f5f5;
    color: #222;
}
tr:last-child td { border-bottom: none; }
tr:hover td { background: #fafafa; }

/* Icono dispositivo */
.device-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.device-icon {
    width: 36px; height: 36px;
    border-radius: 9px;
    background: #E1F5EE;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.device-icon svg { width: 18px; height: 18px; fill: none; stroke: #0F6E56; stroke-width: 2; }

/* Badges estado */
.badge-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: .3rem .7rem;
    border-radius: 6px;
    font-size: .8rem;
    font-weight: 500;
}
.badge-status::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.badge-activo   { background: #E1F5EE; color: #0F6E56; }
.badge-activo::before   { background: #1D9E75; }
.badge-inactivo { background: #FCEBEB; color: #a32d2d; }
.badge-inactivo::before { background: #E24B4A; }

/* MAC address */
.mac-code {
    font-family: monospace;
    font-size: .85rem;
    color: #888;
    background: #f4f3f8;
    padding: .2rem .5rem;
    border-radius: 5px;
}

/* Fecha */
.date-cell { color: #999; font-size: .88rem; }

/* Botones acción */
.action-btns { display: flex; gap: 5px; }

.btn-action {
    padding: .35rem .7rem;
    border-radius: 7px;
    font-size: .82rem;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    border: none;
    font-family: 'DM Sans', sans-serif;
    transition: opacity .15s;
}
.btn-action:hover { opacity: .75; }

.btn-view   { background: #E6F1FB; color: #185FA5; }
.btn-edit   { background: #E1F5EE; color: #0F6E56; }
.btn-delete { background: #FCEBEB; color: #a32d2d; }

/* ── Paginador ── */
.paginator-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem;
    border-top: 1px solid #f0f0f0;
    flex-wrap: wrap;
    gap: .5rem;
}

.paginator-info { font-size: .88rem; color: #bbb; }

.pagination { display: flex; list-style: none; gap: .35rem; flex-wrap: wrap; }

.pagination li a,
.pagination li span {
    display: inline-block;
    padding: .45rem .9rem;
    border-radius: 7px;
    font-size: .88rem;
    background: #f4f3f8;
    color: #555;
    text-decoration: none;
    transition: background .15s;
}
.pagination li a:hover { background: #d9f0e9; color: #0F6E56; }
.pagination li.active a { background: #1D9E75; color: #fff; }
.pagination li.disabled span { color: #ccc; background: #fafafa; }

/* Flash */
.message { padding: .9rem 1.3rem; border-radius: 9px; margin-bottom: 1rem; font-size: .92rem; }
.message.success { background: #eaf3de; border: 1px solid #97c459; color: #3b6d11; }
.message.error   { background: #fcebeb; border: 1px solid #f09595; color: #a32d2d; }
.message.warning { background: #faeeda; border: 1px solid #ef9f27; color: #854f0b; }
</style>

<!-- ── TOPBAR ── -->
<div class="topbar">

    <div class="topbar-left">
        <div class="topbar-logo">
            <svg viewBox="0 0 24 24">
                <rect x="2" y="7" width="20" height="14" rx="2"/>
                <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                <line x1="12" y1="12" x2="12" y2="16"/>
                <line x1="10" y1="14" x2="14" y2="14"/>
            </svg>
        </div>
        <span class="topbar-title">Dispositivos IoT</span>
    </div>

    <div class="topbar-right">

        <?= $this->Html->link(
            '<svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg> Volver',
            '/',
            ['class' => 'btn-back', 'escape' => false]
        ) ?>

        <div class="topbar-divider"></div>

        <?= $this->Html->link(
            '<svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Nuevo Dispositivo',
            ['action' => 'add'],
            ['class' => 'btn-new', 'escape' => false]
        ) ?>

        <?= $this->Form->create(null, ['url' => ['controller' => 'Users', 'action' => 'logout']]) ?>
            <button type="submit" class="btn-logout">
                <svg viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Cerrar Sesión
            </button>
        <?= $this->Form->end() ?>

    </div>
</div>

<!-- ── CONTENIDO ── -->
<div class="main-content">

    <?= $this->Flash->render() ?>

    <!-- Estadísticas -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="label">Total dispositivos</div>
            <div class="value teal"><?= $this->Paginator->param('count') ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Página actual</div>
            <div class="value"><?= $this->Paginator->param('page') ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Total de páginas</div>
            <div class="value purple"><?= $this->Paginator->param('pageCount') ?></div>
        </div>
    </div>

    <!-- Tabla -->
    <div class="table-card">
        <div class="table-header">
            <h3>Dispositivos registrados</h3>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('id', '#') ?></th>
                        <th><?= $this->Paginator->sort('tipo', 'Tipo') ?></th>
                        <th><?= $this->Paginator->sort('ubicacion', 'Ubicación') ?></th>
                        <th><?= $this->Paginator->sort('estado', 'Estado') ?></th>
                        <th><?= $this->Paginator->sort('mac_address', 'MAC') ?></th>
                        <th><?= $this->Paginator->sort('ultima_conexion', 'Última conexión') ?></th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dispositivosiot as $d): ?>
                    <tr>
                        <td style="color:#bbb;font-size:.82rem">
                            <?= str_pad($d->id, 3, '0', STR_PAD_LEFT) ?>
                        </td>

                        <td>
                            <div class="device-cell">
                                <div class="device-icon">
                                    <svg viewBox="0 0 24 24">
                                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                                    </svg>
                                </div>
                                <span style="font-weight:500"><?= h($d->tipo) ?></span>
                            </div>
                        </td>

                        <td style="color:#666"><?= h($d->ubicacion) ?></td>

                        <td>
                            <?php $est = strtolower($d->estado ?? 'inactivo'); ?>
                            <span class="badge-status badge-<?= $est ?>">
                                <?= ucfirst($est) ?>
                            </span>
                        </td>

                        <td>
                            <span class="mac-code"><?= h($d->mac_address) ?></span>
                        </td>

                        <td class="date-cell">
                            <?= $d->ultima_conexion instanceof \Cake\I18n\DateTime
                                ? $d->ultima_conexion->format('d/m/Y H:i')
                                : h($d->ultima_conexion) ?>
                        </td>

                        <td>
                            <div class="action-btns">
                                <?= $this->Html->link('Ver',
                                    ['action' => 'view', $d->id],
                                    ['class' => 'btn-action btn-view']) ?>
                                <?= $this->Html->link('Editar',
                                    ['action' => 'edit', $d->id],
                                    ['class' => 'btn-action btn-edit']) ?>
                                <?= $this->Form->postLink('Eliminar',
                                    ['action' => 'delete', $d->id],
                                    [
                                        'class'   => 'btn-action btn-delete',
                                        'confirm' => __('¿Eliminar el dispositivo #{0}?', $d->id),
                                    ]) ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="paginator-wrap">
            <p class="paginator-info">
                <?= $this->Paginator->counter('Mostrando {{current}} de {{count}} registros · Página {{page}} de {{pages}}') ?>
            </p>
            <ul class="pagination">
                <li><?= $this->Paginator->first('« Primero') ?></li>
                <li><?= $this->Paginator->prev('‹ Anterior') ?></li>
                <?= $this->Paginator->numbers(['tag' => 'li']) ?>
                <li><?= $this->Paginator->next('Siguiente ›') ?></li>
                <li><?= $this->Paginator->last('Último »') ?></li>
            </ul>
        </div>
    </div>

</div>