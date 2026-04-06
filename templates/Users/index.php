<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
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
    background: linear-gradient(135deg, #534AB7, #1D9E75);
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

/* Botón volver */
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

/* Botón nuevo */
.btn-new {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: .6rem 1rem;
    border-radius: 9px;
    background: #534AB7;
    color: #fff;
    font-size: .9rem;
    font-weight: 500;
    font-family: 'DM Sans', sans-serif;
    text-decoration: none;
    transition: background .2s;
}
.btn-new:hover { background: #3C3489; color: #fff; }
.btn-new svg { width: 15px; height: 15px; fill: none; stroke: white; stroke-width: 2.5; }

/* Botón logout */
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

/* Divisor vertical */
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

/* ── Estadísticas ── */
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
.stat-card .value.purple { color: #534AB7; }
.stat-card .value.teal   { color: #1D9E75; }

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
th a:hover { color: #534AB7; }

td {
    padding: .8rem 1.2rem;
    border-bottom: 1px solid #f5f5f5;
    color: #222;
}

tr:last-child td { border-bottom: none; }
tr:hover td { background: #fafafa; }

/* Avatar */
.name-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.avatar {
    width: 36px; height: 36px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: .8rem;
    font-weight: 600;
    flex-shrink: 0;
}

/* Badge idioma */
.badge-lang {
    display: inline-block;
    padding: .25rem .6rem;
    border-radius: 5px;
    background: #f4f3f8;
    color: #534AB7;
    font-size: .8rem;
    font-weight: 600;
    letter-spacing: .04em;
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
.btn-edit   { background: #EEEDFE; color: #534AB7; }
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
.pagination li a:hover { background: #eeedfc; color: #534AB7; }
.pagination li.active a { background: #534AB7; color: #fff; }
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
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
        </div>
        <span class="topbar-title">Gestión de Usuarios</span>
    </div>

    <div class="topbar-right">

        <?= $this->Html->link(
            '<svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg> Volver',
            '/',
            ['class' => 'btn-back', 'escape' => false]
        ) ?>

        <div class="topbar-divider"></div>

        <?= $this->Html->link(
            '<svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg> Nuevo Usuario',
            ['action' => 'add'],
            ['class' => 'btn-new', 'escape' => false]
        ) ?>

        <?= $this->Form->create(null, ['url' => ['action' => 'logout']]) ?>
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
            <div class="label">Total usuarios</div>
            <div class="value purple"><?= $this->Paginator->param('count') ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Página actual</div>
            <div class="value"><?= $this->Paginator->param('page') ?></div>
        </div>
        <div class="stat-card">
            <div class="label">Total de páginas</div>
            <div class="value teal"><?= $this->Paginator->param('pageCount') ?></div>
        </div>
    </div>

    <!-- Tabla -->
    <div class="table-card">
        <div class="table-header">
            <h3>Usuarios registrados</h3>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th><?= $this->Paginator->sort('idUsuarios', '#') ?></th>
                        <th><?= $this->Paginator->sort('nombre', 'Nombre') ?></th>
                        <th><?= $this->Paginator->sort('correo', 'Correo') ?></th>
                        <th><?= $this->Paginator->sort('ci', 'CI') ?></th>
                        <th><?= $this->Paginator->sort('language', 'Idioma') ?></th>
                        <th><?= $this->Paginator->sort('created', 'Creado') ?></th>
                        <th><?= $this->Paginator->sort('modified', 'Modificado') ?></th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $avatarBg = ['#EEEDFE','#E1F5EE','#FAEEDA','#FBEAF0','#E6F1FB'];
                    $avatarFg = ['#534AB7','#0F6E56','#854F0B','#993556','#185FA5'];
                    $i = 0;
                    foreach ($users as $user):
                        $initials = strtoupper(
                            mb_substr($user->nombre  ?? '?', 0, 1) .
                            mb_substr($user->apellido ?? '',  0, 1)
                        );
                        $ci = $i % count($avatarBg);
                        $i++;
                    ?>
                    <tr>
                        <td style="color:#bbb;font-size:.82rem">
                            <?= str_pad($this->Number->format($user->idUsuarios), 3, '0', STR_PAD_LEFT) ?>
                        </td>

                        <td>
                            <div class="name-cell">
                                <div class="avatar" style="background:<?= $avatarBg[$ci] ?>;color:<?= $avatarFg[$ci] ?>">
                                    <?= h($initials) ?>
                                </div>
                                <div>
                                    <div style="font-weight:500"><?= h($user->nombre) ?></div>
                                    <div style="font-size:.82rem;color:#bbb"><?= h($user->apellido) ?></div>
                                </div>
                            </div>
                        </td>

                        <td style="color:#777"><?= h($user->correo) ?></td>
                        <td><?= h($user->ci) ?></td>

                        <td>
                            <span class="badge-lang"><?= h(strtoupper($user->language)) ?></span>
                        </td>

                        <td class="date-cell">
                            <?= $user->created instanceof \Cake\I18n\DateTime
                                ? $user->created->format('d/m/Y')
                                : h($user->created) ?>
                        </td>

                        <td class="date-cell">
                            <?= $user->modified instanceof \Cake\I18n\DateTime
                                ? $user->modified->format('d/m/Y')
                                : h($user->modified) ?>
                        </td>

                        <td>
                            <div class="action-btns">
                                <?= $this->Html->link('Ver',
                                    ['action' => 'view', $user->idUsuarios],
                                    ['class' => 'btn-action btn-view']) ?>
                                <?= $this->Html->link('Editar',
                                    ['action' => 'edit', $user->idUsuarios],
                                    ['class' => 'btn-action btn-edit']) ?>
                                <?= $this->Form->postLink('Eliminar',
                                    ['action' => 'delete', $user->idUsuarios],
                                    [
                                        'class'   => 'btn-action btn-delete',
                                        'confirm' => __('¿Estás seguro de eliminar al usuario #{0}?', $user->idUsuarios),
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