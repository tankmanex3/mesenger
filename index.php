<?php
// UI shell; all data operations happen via /api endpoints.
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mesenger</title>
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body>
    <div class="app">
      <aside class="sidebar">
        <div class="sidebar__top">
          <div class="brand">
            <div class="brand__dot" aria-hidden="true"></div>
            <div class="brand__text">
              <div class="brand__title">Mesenger</div>
              <div class="brand__subtitle" id="meSubtitle">Cargando…</div>
            </div>
          </div>

          <div class="search">
            <input id="searchInput" type="search" placeholder="Buscar usuarios" autocomplete="off" />
          </div>
        </div>

        <div class="sidebar__list" id="chatList" aria-label="Lista de chats"></div>

        <div class="sidebar__bottom">
          <button class="btn btn--ghost" id="logoutBtn" type="button">Cerrar sesión</button>
        </div>
      </aside>

      <main class="chat">
        <header class="chat__header" id="chatHeader">
          <div class="chatHeader">
            <div class="avatar avatar--lg" id="chatAvatar" aria-hidden="true"></div>
            <div class="chatHeader__meta">
              <div class="chatHeader__name" id="chatTitle">Selecciona un chat</div>
              <div class="chatHeader__hint" id="chatHint">Busca un usuario existente para iniciar conversación.</div>
            </div>
          </div>
        </header>

        <section class="chat__messages" id="messages" aria-label="Mensajes"></section>

        <footer class="chat__composer">
          <form id="sendForm" class="composer" autocomplete="off">
            <input id="messageInput" type="text" placeholder="Escribe un mensaje…" maxlength="2000" disabled />
            <button class="btn btn--primary" id="sendBtn" type="submit" disabled>Enviar</button>
          </form>
        </footer>
      </main>
    </div>

    <div class="modal" id="authModal" aria-hidden="true">
      <div class="modal__backdrop" data-close="1"></div>
      <div class="modal__panel" role="dialog" aria-modal="true" aria-labelledby="authTitle">
        <div class="modal__header">
          <div>
            <div class="modal__title" id="authTitle">Iniciar sesión</div>
            <div class="modal__subtitle">Crea una cuenta o entra para chatear.</div>
          </div>
        </div>

        <div class="tabs">
          <button class="tab tab--active" id="tabLogin" type="button">Login</button>
          <button class="tab" id="tabRegister" type="button">Registro</button>
        </div>

        <form id="loginForm" class="form" autocomplete="off">
          <label class="field">
            <span>Usuario</span>
            <input name="username" required minlength="3" maxlength="50" autocomplete="off" />
          </label>
          <label class="field">
            <span>Contraseña</span>
            <input name="password" type="password" required minlength="6" maxlength="72" autocomplete="off" />
          </label>
          <button class="btn btn--primary btn--block" type="submit">Entrar</button>
          <div class="form__error" id="loginError" role="alert"></div>
        </form>

        <form id="registerForm" class="form form--hidden" autocomplete="off">
          <label class="field">
            <span>Usuario</span>
            <input name="username" required minlength="3" maxlength="50" autocomplete="off" />
          </label>
          <label class="field">
            <span>Nombre a mostrar</span>
            <input name="displayName" required minlength="2" maxlength="60" autocomplete="off" />
          </label>
          <label class="field">
            <span>Contraseña</span>
            <input name="password" type="password" required minlength="6" maxlength="72" autocomplete="off" />
          </label>
          <button class="btn btn--primary btn--block" type="submit">Crear cuenta</button>
          <div class="form__error" id="registerError" role="alert"></div>
        </form>
      </div>
    </div>

    <script src="assets/js/app.js"></script>
  </body>
</html>
