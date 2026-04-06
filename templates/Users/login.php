<?php
/**
 * Vista de Login - CakePHP
 * Archivo: templates/Users/login.php
 */
?>
<!DOCTYPE html>
<style>
@import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap');

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html {
    font-size: clamp(16px, 1.1vw, 20px);
}

body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f4f3f8;
    font-family: 'DM Sans', sans-serif;
}

.login-wrap {
    display: flex;
    align-items: stretch;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 24px 60px rgba(0,0,0,0.12);
    width: 860px;
    max-width: 98vw;
    min-height: 520px;
}

/* ── Panel izquierdo ── */
.login-left {
    background: #0f0f13;
    flex: 1.1;
    padding: 3rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.login-left::before {
    content: '';
    position: absolute;
    width: 320px; height: 320px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(83,74,183,0.35) 0%, transparent 70%);
    top: -80px; left: -80px;
    pointer-events: none;
}

.login-left::after {
    content: '';
    position: absolute;
    width: 220px; height: 220px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(29,158,117,0.2) 0%, transparent 70%);
    bottom: 40px; right: -40px;
    pointer-events: none;
}

.brand { position: relative; z-index: 1; }

.brand-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, #534AB7, #1D9E75);
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 1.5rem;
}

.brand-icon svg { width: 22px; height: 22px; fill: none; stroke: white; stroke-width: 2; }

.brand h1 {
    font-family: 'Syne', sans-serif;
    font-size: 2rem;
    font-weight: 800;
    color: #fff;
    line-height: 1.1;
    letter-spacing: -0.02em;
}

.brand h1 span { color: #534AB7; }

.brand p {
    margin-top: .75rem;
    font-size: .875rem;
    color: rgba(255,255,255,0.45);
    line-height: 1.6;
    font-weight: 300;
}

.left-bottom {
    position: relative;
    z-index: 1;
    font-size: .75rem;
    color: rgba(255,255,255,0.2);
    letter-spacing: .05em;
    text-transform: uppercase;
    font-weight: 500;
}

/* ── Panel derecho ── */
.login-right {
    background: #fff;
    flex: 1;
    padding: 3rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-right h2 {
    font-family: 'Syne', sans-serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: #111;
    margin-bottom: .4rem;
    letter-spacing: -0.02em;
}

.login-right .subtitle {
    font-size: .85rem;
    color: #888;
    margin-bottom: 2rem;
}

/* Flash messages */
.message.error, .message.success, .message.warning {
    padding: .65rem 1rem;
    border-radius: 8px;
    font-size: .82rem;
    margin-bottom: 1.25rem;
}
.message.error   { background: #fcebeb; border: 1px solid #f09595; color: #a32d2d; }
.message.success { background: #eaf3de; border: 1px solid #97c459; color: #3b6d11; }
.message.warning { background: #faeeda; border: 1px solid #ef9f27; color: #854f0b; }

/* Campos */
.field { margin-bottom: 1.25rem; }

.field label {
    display: block;
    font-size: .75rem;
    font-weight: 500;
    color: #666;
    margin-bottom: .5rem;
    text-transform: uppercase;
    letter-spacing: .06em;
}

.field input[type="email"],
.field input[type="password"],
.field input[type="text"] {
    width: 100%;
    padding: .75rem 1rem;
    border: 1px solid #ddd;
    border-radius: 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: .9rem;
    color: #111;
    background: #f9f9fb;
    transition: border .2s, background .2s;
    outline: none;
}

.field input:focus {
    border-color: #534AB7;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(83,74,183,0.1);
}

/* Botón */
.btn-submit {
    width: 100%;
    padding: .85rem;
    border-radius: 10px;
    background: #534AB7;
    color: #fff;
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: .95rem;
    letter-spacing: .01em;
    border: none;
    cursor: pointer;
    margin-top: .5rem;
    transition: background .2s, transform .1s;
}

.btn-submit:hover  { background: #3C3489; }
.btn-submit:active { transform: scale(0.98); }

/* Responsivo */
@media (max-width: 600px) {
    .login-left { display: none; }
    .login-right { padding: 2rem; border-radius: 20px; }
    .login-wrap  { border-radius: 20px; }
}
</style>

<div class="login-wrap">

    <!-- Panel izquierdo: branding -->
    <div class="login-left">
        <div class="brand">
            <div class="brand-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <h1>Panel de<br><span>Administración</span></h1>
            <p>Accede a tu panel seguro para gestionar usuarios y configurar el sistema.</p>
        </div>
        <div class="left-bottom">
            Sistema protegido · Solo usuarios autorizados
        </div>
    </div>

    <!-- Panel derecho: formulario -->
    <div class="login-right">
        <h2>Iniciar Sesión</h2>
        <p class="subtitle">Por favor, ingresa tus credenciales</p>

        <?= $this->Flash->render() ?>

        <?= $this->Form->create(null, ['class' => '']) ?>

            <div class="field">
                <?= $this->Form->label('correo', 'Correo Electrónico') ?>
                <?= $this->Form->control('correo', [
                    'type'        => 'email',
                    'required'    => true,
                    'label'       => false,
                    'placeholder' => 'usuario@correo.com',
                ]) ?>
            </div>

            <div class="field">
                <?= $this->Form->label('password', 'Contraseña') ?>
                <?= $this->Form->control('password', [
                    'type'        => 'password',
                    'required'    => true,
                    'label'       => false,
                    'placeholder' => '••••••••',
                ]) ?>
            </div>

            <?= $this->Form->button('Entrar', ['class' => 'btn-submit']) ?>

        <?= $this->Form->end() ?>
    </div>

</div>