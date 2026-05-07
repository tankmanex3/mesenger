const API = (path) => `api/${path}`;

const state = {
  me: null,
  activeUser: null,
  conversations: [],
  usersSearch: [],
  messages: [],
  pollTimer: null,
};

const el = (id) => document.getElementById(id);
const chatListEl = el("chatList");
const messagesEl = el("messages");
const searchInputEl = el("searchInput");
const meSubtitleEl = el("meSubtitle");
const logoutBtnEl = el("logoutBtn");

const chatTitleEl = el("chatTitle");
const chatHintEl = el("chatHint");
const messageInputEl = el("messageInput");
const sendBtnEl = el("sendBtn");
const sendFormEl = el("sendForm");

const authModalEl = el("authModal");
const tabLoginEl = el("tabLogin");
const tabRegisterEl = el("tabRegister");
const loginFormEl = el("loginForm");
const registerFormEl = el("registerForm");
const loginErrorEl = el("loginError");
const registerErrorEl = el("registerError");

function formatTime(iso) {
  const d = new Date(iso);
  if (Number.isNaN(d.getTime())) return "";
  return d.toLocaleTimeString([], { hour: "2-digit", minute: "2-digit" });
}

function formatDay(iso) {
  const d = new Date(iso);
  if (Number.isNaN(d.getTime())) return "";
  return d.toLocaleDateString([], { year: "numeric", month: "short", day: "numeric" });
}

async function apiFetch(path, options = {}) {
  const res = await fetch(API(path), {
    headers: { "Content-Type": "application/json", ...(options.headers || {}) },
    credentials: "same-origin",
    ...options,
  });
  const text = await res.text();
  let data = null;
  try {
    data = text ? JSON.parse(text) : null;
  } catch {
    data = { ok: false, error: "Respuesta inválida del servidor.", raw: text };
  }
  if (!res.ok) {
    const msg = (data && (data.error || data.message)) || `HTTP ${res.status}`;
    throw new Error(msg);
  }
  return data;
}

function openAuthModal() {
  clearAuthForms();
  authModalEl.classList.add("modal--open");
  authModalEl.setAttribute("aria-hidden", "false");
}

function closeAuthModal() {
  authModalEl.classList.remove("modal--open");
  authModalEl.setAttribute("aria-hidden", "true");
}

function setAuthTab(tab) {
  const isLogin = tab === "login";
  tabLoginEl.classList.toggle("tab--active", isLogin);
  tabRegisterEl.classList.toggle("tab--active", !isLogin);
  loginFormEl.classList.toggle("form--hidden", !isLogin);
  registerFormEl.classList.toggle("form--hidden", isLogin);
  loginErrorEl.textContent = "";
  registerErrorEl.textContent = "";
  clearAuthForms();
}

function clearAuthForms() {
  try {
    loginFormEl.reset();
    registerFormEl.reset();
  } catch {
    // ignore
  }
  loginErrorEl.textContent = "";
  registerErrorEl.textContent = "";
  for (const input of authModalEl.querySelectorAll("input")) {
    input.value = "";
  }
}

function escapeHtml(str) {
  return str
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}

function renderChatList(items, activeId) {
  chatListEl.innerHTML = "";
  if (!items.length) {
    const empty = document.createElement("div");
    empty.className = "row";
    empty.style.cursor = "default";
    empty.innerHTML = `<div class="row__meta"><div class="row__name">Sin conversaciones</div><div class="row__last">Busca un usuario y envía un mensaje.</div></div>`;
    chatListEl.appendChild(empty);
    return;
  }

  for (const it of items) {
    const row = document.createElement("div");
    row.className = `row ${activeId === it.user_id ? "row--active" : ""}`;
    row.dataset.userId = String(it.user_id);
    row.innerHTML = `
      <div class="avatar" aria-hidden="true"></div>
      <div class="row__meta">
        <div class="row__name">${escapeHtml(it.display_name || it.username)}</div>
        <div class="row__last">${escapeHtml(it.last_text || "")}</div>
      </div>
      <div class="row__time">${it.last_at ? escapeHtml(formatTime(it.last_at)) : ""}</div>
    `;
    row.addEventListener("click", () => {
      setActiveUser({ id: it.user_id, username: it.username, display_name: it.display_name });
    });
    chatListEl.appendChild(row);
  }
}

function renderMessages(msgs) {
  messagesEl.innerHTML = "";
  let lastDay = "";

  for (const m of msgs) {
    const day = formatDay(m.created_at);
    if (day && day !== lastDay) {
      lastDay = day;
      const dayEl = document.createElement("div");
      dayEl.className = "day";
      dayEl.textContent = day;
      messagesEl.appendChild(dayEl);
    }

    const wrap = document.createElement("div");
    const mine = m.sender_id === state.me.id;
    wrap.className = `msg ${mine ? "msg--me" : ""}`;
    wrap.innerHTML = `
      ${mine ? "" : '<div class="avatar" aria-hidden="true"></div>'}
      <div class="bubble">${escapeHtml(m.body || "")}</div>
      <div class="metaTime">${escapeHtml(formatTime(m.created_at))}</div>
    `;
    messagesEl.appendChild(wrap);
  }

  messagesEl.scrollTop = messagesEl.scrollHeight;
}

function setActiveUser(user) {
  state.activeUser = user;
  chatTitleEl.textContent = user.display_name || user.username;
  chatHintEl.textContent = `Chat con @${user.username}`;
  messageInputEl.disabled = false;
  sendBtnEl.disabled = false;
  loadMessages();
  renderChatList(state.conversations, user.id);
}

async function loadMe() {
  try {
    const data = await apiFetch("me.php");
    state.me = data.user;
    meSubtitleEl.textContent = `Conectado como @${state.me.username}`;
    closeAuthModal();
    return true;
  } catch {
    state.me = null;
    meSubtitleEl.textContent = "No autenticado";
    openAuthModal();
    return false;
  }
}

async function loadConversations() {
  const data = await apiFetch("conversations.php");
  state.conversations = data.items || [];
  const listToRender = searchInputEl.value.trim() ? state.usersSearch : state.conversations;
  renderChatList(listToRender, state.activeUser ? state.activeUser.id : null);
}

async function searchUsers(q) {
  if (!q) {
    state.usersSearch = [];
    renderChatList(state.conversations, state.activeUser ? state.activeUser.id : null);
    return;
  }
  const data = await apiFetch(`users.php?search=${encodeURIComponent(q)}`);
  state.usersSearch = data.items || [];
  renderChatList(state.usersSearch, state.activeUser ? state.activeUser.id : null);
}

async function loadMessages() {
  if (!state.activeUser) return;
  const data = await apiFetch(`messages.php?user_id=${encodeURIComponent(state.activeUser.id)}`);
  state.messages = data.items || [];
  renderMessages(state.messages);
}

async function sendMessage(text) {
  if (!state.activeUser) throw new Error("Selecciona un chat primero.");
  const payload = { to_user_id: state.activeUser.id, text };
  await apiFetch("messages.php", { method: "POST", body: JSON.stringify(payload) });
  await Promise.all([loadMessages(), loadConversations()]);
}

function startPolling() {
  stopPolling();
  state.pollTimer = setInterval(async () => {
    if (!state.me) return;
    try {
      await loadConversations();
      if (state.activeUser) await loadMessages();
    } catch {
      // ignore
    }
  }, 2500);
}

function stopPolling() {
  if (state.pollTimer) clearInterval(state.pollTimer);
  state.pollTimer = null;
}

authModalEl.addEventListener("click", (e) => {
  const t = e.target;
  if (t && t.dataset && t.dataset.close) return;
});
tabLoginEl.addEventListener("click", () => setAuthTab("login"));
tabRegisterEl.addEventListener("click", () => setAuthTab("register"));

loginFormEl.addEventListener("submit", async (e) => {
  e.preventDefault();
  loginErrorEl.textContent = "";
  const fd = new FormData(loginFormEl);
  const payload = { username: String(fd.get("username") || ""), password: String(fd.get("password") || "") };
  try {
    await apiFetch("login.php", { method: "POST", body: JSON.stringify(payload) });
    await loadMe();
    await loadConversations();
    startPolling();
  } catch (err) {
    loginErrorEl.textContent = err.message || "No se pudo iniciar sesión.";
  }
});

registerFormEl.addEventListener("submit", async (e) => {
  e.preventDefault();
  registerErrorEl.textContent = "";
  const fd = new FormData(registerFormEl);
  const payload = {
    username: String(fd.get("username") || ""),
    displayName: String(fd.get("displayName") || ""),
    password: String(fd.get("password") || ""),
  };
  try {
    await apiFetch("register.php", { method: "POST", body: JSON.stringify(payload) });
    await apiFetch("login.php", { method: "POST", body: JSON.stringify({ username: payload.username, password: payload.password }) });
    await loadMe();
    await loadConversations();
    startPolling();
  } catch (err) {
    registerErrorEl.textContent = err.message || "No se pudo crear la cuenta.";
  }
});

logoutBtnEl.addEventListener("click", async () => {
  try {
    await apiFetch("logout.php", { method: "POST", body: "{}" });
  } finally {
    stopPolling();
    state.activeUser = null;
    state.conversations = [];
    state.usersSearch = [];
    state.messages = [];
    messageInputEl.disabled = true;
    sendBtnEl.disabled = true;
    chatTitleEl.textContent = "Selecciona un chat";
    chatHintEl.textContent = "Busca un usuario existente para iniciar conversación.";
    messagesEl.innerHTML = "";
    clearAuthForms();
    await loadMe();
  }
});

searchInputEl.addEventListener("input", () => {
  const q = searchInputEl.value.trim();
  searchUsers(q);
});

sendFormEl.addEventListener("submit", async (e) => {
  e.preventDefault();
  const text = messageInputEl.value.trim();
  if (!text) return;
  messageInputEl.value = "";
  try {
    await sendMessage(text);
  } catch (err) {
    alert(err.message || "No se pudo enviar.");
  } finally {
    messageInputEl.focus();
  }
});

(async function boot() {
  setAuthTab("login");
  const ok = await loadMe();
  if (ok) {
    await loadConversations();
    startPolling();
  }
})();
