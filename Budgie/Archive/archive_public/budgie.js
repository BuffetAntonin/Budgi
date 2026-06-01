// ── Storage ──────────────────────────────────────────────────
const DB = {
  getUsers:     () => JSON.parse(localStorage.getItem('budgie_users') || '[]'),
  saveUsers:    (u) => localStorage.setItem('budgie_users', JSON.stringify(u)),
  getSession:   () => JSON.parse(localStorage.getItem('budgie_sess') || 'null'),
  saveSession:  (u) => localStorage.setItem('budgie_sess', JSON.stringify(u)),
  clearSession: ()  => localStorage.removeItem('budgie_sess'),
};

// ── Guards ────────────────────────────────────────────────────
function requireAuth() {
  if (!DB.getSession()) {
    window.location.href = 'login.php';
    return false;
  }
  return true;
}

function redirectIfAuth() {
  if (DB.getSession()) {
    window.location.href = 'comptes.php';
  }
}

// ── Nav injection ─────────────────────────────────────────────
function injectNav(activePage) {
  const sess = DB.getSession();
  if (!sess) return;
  const el = document.getElementById('nav-placeholder');
  if (!el) return;
  el.innerHTML = `
    <nav class="navbar">
      <div class="nav-logo">Budgie</div>
      <div class="nav-links">
        <a href="comptes.php" class="nav-item ${activePage === 'comptes' ? 'active' : ''}">Mes Comptes</a>
        <a href="profil.php"  class="nav-item ${activePage === 'profil'  ? 'active' : ''}">Profil</a>
        <a href="#" class="nav-item logout" onclick="doLogout(); return false;">Déconnexion</a>
      </div>
    </nav>`;
}

function doLogout() {
  DB.clearSession();
  window.location.href = 'login.php';
}

// ── Alerts ────────────────────────────────────────────────────
function showAlert(id, msg, type) {
  const el = document.getElementById(id);
  if (!el) return;
  el.className = 'alert alert-' + (type || 'err');
  el.textContent = msg;
  el.style.display = 'block';
}

function hideAlert(id) {
  const el = document.getElementById(id);
  if (el) el.style.display = 'none';
}

// ── XSS escape ────────────────────────────────────────────────
function esc(s) {
  return String(s)
    .replace(/&/g,'&amp;').replace(/</g,'&lt;')
    .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}