<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>FarmLog — Login & Sign Up</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}

:root{
  --forest:#0d2b0e;
  --green:#1e5c22;
  --lime:#4caf50;
  --mint:#a8d5a2;
  --cream:#faf8f2;
  --gold:#d4a017;
  --text:#1a2e1b;
}

body{
  font-family:'Outfit',sans-serif;
  min-height:100vh;
  background:var(--forest);
  display:flex;
  align-items:center;
  justify-content:center;
}

/* ── ANIMATED BACKGROUND ── */
.bg-canvas{
  position:fixed;inset:0;z-index:0;
  background:linear-gradient(160deg, #061508 0%, #0d2b0e 40%, #1a4a1e 70%, #0a1f0b 100%);
}
.bg-canvas canvas{position:absolute;inset:0;}

/* Floating seeds */
.seed{
  position:fixed;font-size:1.4rem;opacity:0;
  animation:floatSeed linear infinite;
  pointer-events:none;z-index:1;
  filter:drop-shadow(0 0 6px rgba(168,213,162,0.4));
}
@keyframes floatSeed{
  0%   {transform:translateY(110vh) rotate(0deg);opacity:0;}
  10% {opacity:0.7;}
  90% {opacity:0.5;}
  100%{transform:translateY(-10vh) rotate(360deg);opacity:0;}
}

/* ── MAIN CARD ── */
.auth-wrapper{
  position:relative;z-index:10;
  width:100%;max-width:960px;
  margin:0 auto;padding:16px;
  display:flex;gap:0;
  min-height:100vh;
  align-items:center;
  justify-content:center;
}

.auth-card{
  display:flex;width:100%;
  border-radius:28px;overflow:hidden;
  box-shadow:0 40px 100px rgba(0,0,0,0.6),0 0 0 1px rgba(168,213,162,0.15);
  min-height:600px;
}

/* ── LEFT PANEL ── */
.panel-left{
  flex:1.1;
  background:linear-gradient(145deg,#0f3311 0%,#1a5e1e 50%,#0d2b0e 100%);
  padding:52px 44px;
  display:flex;flex-direction:column;justify-content:space-between;
  position:relative;overflow:hidden;
}
.panel-left::before{
  content:'';position:absolute;inset:0;
  background:url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='40' cy='40' r='30'/%3E%3C/g%3E%3C/svg%3E");
}
.panel-left .big-leaf{
  position:absolute;right:-40px;top:-40px;
  font-size:14rem;opacity:0.06;transform:rotate(-25deg);
  pointer-events:none;line-height:1;
}
.panel-left .bottom-leaf{
  position:absolute;left:-30px;bottom:-30px;
  font-size:10rem;opacity:0.06;transform:rotate(15deg);
  pointer-events:none;line-height:1;
}

.brand{
  display:flex;align-items:center;gap:14px;
  font-family:'Playfair Display',serif;
  font-size:1.7rem;color:#fff;font-weight:700;
  position:relative;z-index:2;
}
.brand-icon{
  width:52px;height:52px;background:rgba(255,255,255,0.12);
  border-radius:14px;display:flex;align-items:center;justify-content:center;
  font-size:1.6rem;border:1px solid rgba(255,255,255,0.2);
  backdrop-filter:blur(10px);
}

.left-hero{position:relative;z-index:2;}
.left-hero h2{
  font-family:'Playfair Display',serif;
  font-size:2.3rem;color:#fff;font-weight:700;line-height:1.2;
  margin-bottom:16px;
}
.left-hero h2 em{color:var(--mint);font-style:italic;}
.left-hero p{color:rgba(255,255,255,0.65);font-size:0.95rem;line-height:1.7;margin-bottom:28px;}

.feature-list{list-style:none;padding:0;margin:0;position:relative;z-index:2;}
.feature-list li{
  display:flex;align-items:center;gap:12px;
  color:rgba(255,255,255,0.8);font-size:0.9rem;
  padding:9px 0;border-bottom:1px solid rgba(255,255,255,0.08);
}
.feature-list li:last-child{border:none;}
.feature-list .icon{
  width:32px;height:32px;border-radius:8px;
  background:rgba(76,175,80,0.2);border:1px solid rgba(76,175,80,0.3);
  display:flex;align-items:center;justify-content:center;font-size:0.9rem;flex-shrink:0;
}
.left-bottom{color:rgba(255,255,255,0.4);font-size:0.78rem;position:relative;z-index:2;}

/* ── RIGHT PANEL ── */
.panel-right{
  flex:1;background:var(--cream);
  padding:44px 40px;
  display:flex;flex-direction:column;justify-content:center;
  position:relative;overflow:hidden;
}
.panel-right::before{
  content:'';position:absolute;top:-80px;right:-80px;
  width:200px;height:200px;border-radius:50%;
  background:radial-gradient(circle,rgba(76,175,80,0.08),transparent 70%);
}

/* ── TOGGLE TABS ── */
.auth-tabs{
  display:flex;background:#e8f0e9;border-radius:12px;
  padding:4px;margin-bottom:28px;position:relative;
}
.auth-tab{
  flex:1;padding:10px;text-align:center;
  border-radius:9px;cursor:pointer;
  font-size:0.88rem;font-weight:600;
  color:#6b8c6d;transition:all 0.3s;border:none;background:none;
  position:relative;z-index:1;
}
.auth-tab.active{color:var(--forest);background:#fff;box-shadow:0 2px 12px rgba(0,0,0,0.1);}
.tab-slider{
  position:absolute;top:4px;left:4px;
  height:calc(100% - 8px);width:calc(50% - 4px);
  background:#fff;border-radius:9px;
  box-shadow:0 2px 12px rgba(0,0,0,0.1);
  transition:transform 0.35s cubic-bezier(.34,1.56,.64,1);
}
.tab-slider.right{transform:translateX(100%);}

/* ── FORMS ── */
.form-section{display:none;}
.form-section.active{display:block;animation:fadeSlide 0.4s ease;}
@keyframes fadeSlide{from{opacity:0;transform:translateX(20px);}to{opacity:1;transform:translateX(0);}}

.form-head h3{
  font-family:'Playfair Display',serif;
  font-size:1.6rem;color:var(--forest);font-weight:700;margin-bottom:4px;
}
.form-head p{font-size:0.87rem;color:#6b8c6d;margin-bottom:24px;}

.inp-group{margin-bottom:14px;position:relative;}
.inp-label{
  font-size:0.75rem;font-weight:600;color:#4a6b4c;
  text-transform:uppercase;letter-spacing:0.05em;margin-bottom:5px;display:block;
}
.inp-wrap{position:relative;}
.inp-wrap .inp-icon{
  position:absolute;left:14px;top:50%;transform:translateY(-50%);
  color:#8aaa8c;font-size:1rem;pointer-events:none;
  transition:color 0.2s;
}
.inp-field{
  width:100%;padding:11px 14px 11px 42px;
  border:1.5px solid #d0e4d1;border-radius:11px;
  font-family:'Outfit',sans-serif;font-size:0.93rem;
  background:#fff;color:var(--text);
  transition:border-color 0.2s,box-shadow 0.2s;outline:none;
}
.inp-field:focus{border-color:var(--lime);box-shadow:0 0 0 3px rgba(76,175,80,0.12);}
.inp-field:focus + .inp-icon,.inp-wrap:has(.inp-field:focus) .inp-icon{color:var(--lime);}
.inp-toggle{
  position:absolute;right:14px;top:50%;transform:translateY(-50%);
  background:none;border:none;color:#8aaa8c;cursor:pointer;font-size:1rem;
  transition:color 0.2s;padding:0;
}
.inp-toggle:hover{color:var(--green);}

/* Password strength */
.pw-strength{margin-top:6px;}
.pw-bars{display:flex;gap:4px;}
.pw-bar{flex:1;height:4px;border-radius:2px;background:#dce8dd;transition:background 0.3s;}
.pw-bar.weak    {background:#ef4444;}
.pw-bar.fair    {background:#f59e0b;}
.pw-bar.good    {background:#3b82f6;}
.pw-bar.strong {background:#16a34a;}
.pw-text{font-size:0.72rem;color:#6b8c6d;margin-top:3px;}

/* Row */
.inp-row{display:grid;grid-template-columns:1fr 1fr;gap:12px;}

/* Submit */
.btn-auth{
  width:100%;padding:13px;
  background:linear-gradient(135deg,var(--green),#2e7d32);
  color:#fff;border:none;border-radius:12px;
  font-family:'Outfit',sans-serif;font-size:0.97rem;font-weight:700;
  cursor:pointer;transition:all 0.25s;position:relative;overflow:hidden;
  margin-top:6px;letter-spacing:0.02em;
}
.btn-auth::before{
  content:'';position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(255,255,255,0.15),transparent);
  border-radius:inherit;
}
.btn-auth:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(30,92,34,0.4);}
.btn-auth:active{transform:translateY(0);}
.btn-auth:disabled{opacity:0.6;cursor:not-allowed;transform:none;}
.btn-auth .spinner{
  display:inline-block;width:18px;height:18px;
  border:2px solid rgba(255,255,255,0.3);border-top-color:#fff;
  border-radius:50%;animation:spin 0.7s linear infinite;
  margin-right:8px;vertical-align:middle;
}
@keyframes spin{to{transform:rotate(360deg);}}

/* Alert */
.auth-alert{
  padding:11px 16px;border-radius:10px;font-size:0.87rem;
  margin-bottom:14px;display:none;align-items:center;gap:10px;font-weight:500;
}
.auth-alert.error{background:#fee2e2;color:#dc2626;border:1px solid #fca5a5;}
.auth-alert.success{background:#dcfce7;color:#15803d;border:1px solid #86efac;}
.auth-alert.show{display:flex;}

/* Demo hint */
.demo-hint{
  background:#f0f7f0;border-radius:10px;padding:10px 14px;
  font-size:0.8rem;color:#4a6b4c;margin-bottom:16px;
  border:1px solid #d0e4d1;display:flex;align-items:center;gap:8px;
}

/* Divider */
.or-divider{display:flex;align-items:center;gap:12px;margin:14px 0;color:#8aaa8c;font-size:0.8rem;}
.or-divider::before,.or-divider::after{content:'';flex:1;height:1px;background:#d0e4d1;}

/* Checkbox */
.check-wrap{display:flex;align-items:flex-start;gap:10px;margin:10px 0;}
.check-wrap input[type=checkbox]{width:16px;height:16px;accent-color:var(--lime);margin-top:2px;flex-shrink:0;}
.check-wrap label{font-size:0.82rem;color:#4a6b4c;line-height:1.4;}
.check-wrap a{color:var(--green);font-weight:600;text-decoration:none;}

/* Switch link */
.switch-link{text-align:center;font-size:0.83rem;color:#6b8c6d;margin-top:16px;}
.switch-link a{color:var(--green);font-weight:700;cursor:pointer;text-decoration:none;}

/* ── TOAST ── */
.toast-farm{
  position:fixed;bottom:28px;right:28px;z-index:9999;
  background:#fff;color:var(--forest);
  padding:14px 22px;border-radius:14px;
  box-shadow:0 10px 40px rgba(0,0,0,0.2);
  font-weight:600;font-size:0.9rem;
  transform:translateY(90px);opacity:0;
  transition:all 0.4s cubic-bezier(.34,1.56,.64,1);
  display:flex;align-items:center;gap:10px;border-left:4px solid var(--lime);
}
.toast-farm.show{transform:translateY(0);opacity:1;}

/* Responsive */
@media(max-width:768px){
  .auth-card{flex-direction:column;min-height:auto;border-radius:20px;}
  .panel-left{padding:32px 28px;flex:none;}
  .panel-left .big-leaf,.panel-left .bottom-leaf{display:none;}
  .panel-right{padding:28px 24px;}
  .left-hero h2{font-size:1.6rem;}
  .inp-row{grid-template-columns:1fr;}
  .feature-list{display:none;}
  body{overflow-y:auto;}
  .auth-wrapper{min-height:auto;padding:12px;}
}
</style>
</head>
<body>

<div class="bg-canvas" id="bgCanvas"></div>

<div id="seedsContainer"></div>

<div class="auth-wrapper">
  <div class="auth-card">

    <div class="panel-left">
      <div class="big-leaf">🌿</div>
      <div class="bottom-leaf">🍃</div>

      <div class="brand">
        <div class="brand-icon">🌾</div>
        FarmLog
      </div>

      <div class="left-hero">
        <h2>Grow Smarter,<br><em>Track Better</em></h2>
        <p>Your complete agriculture management system. Log every task from plowing to harvesting — all in one place.</p>

        <ul class="feature-list">
          <li><span class="icon">🚜</span> Log plowing, sowing & harvesting tasks</li>
          <li><span class="icon">💧</span> Track irrigation & fertilizer schedules</li>
          <li><span class="icon">📊</span> Monitor costs and work progress</li>
          <li><span class="icon">👥</span> Assign tasks to workers & teams</li>
          <li><span class="icon">📅</span> Set dates, priorities & deadlines</li>
          <li><span class="icon">🌾</span> Multi-crop & multi-field support</li>
        </ul>
      </div>

      <div class="left-bottom">
        © 2025 FarmLog — Agriculture Management System<br>
        Made for farmers of Pakistan 🇵🇰
      </div>
    </div>

    <div class="panel-right">

      <div class="auth-tabs" role="tablist">
        <div class="tab-slider" id="tabSlider"></div>
        <button class="auth-tab active" id="tabLogin" onclick="switchTab('login')">Sign In</button>
        <button class="auth-tab" id="tabSignup" onclick="switchTab('signup')">Create Account</button>
      </div>

      <div class="auth-alert" id="authAlert">
        <i class="bi bi-exclamation-circle-fill"></i>
        <span id="alertMsg"></span>
      </div>

      <div class="form-section active" id="loginForm">
        <div class="form-head">
          <h3>Welcome Back 👋</h3>
          <p>Sign in to your farm dashboard</p>
        </div>

        <div class="demo-hint">
          <i class="bi bi-info-circle-fill" style="color:var(--lime);font-size:1rem;"></i>
          Demo: <strong>demo@farmlog.com</strong> / <strong>demo1234</strong>
        </div>

        <div class="inp-group">
          <label class="inp-label">Email Address</label>
          <div class="inp-wrap">
            <input class="inp-field" type="email" id="loginEmail" placeholder="you@example.com" autocomplete="email"/>
            <i class="bi bi-envelope inp-icon"></i>
          </div>
        </div>

        <div class="inp-group">
          <label class="inp-label">Password</label>
          <div class="inp-wrap">
            <input class="inp-field" type="password" id="loginPass" placeholder="Your password" autocomplete="current-password" style="padding-right:44px;"/>
            <i class="bi bi-lock inp-icon"></i>
            <button class="inp-toggle" type="button" onclick="togglePw('loginPass',this)"><i class="bi bi-eye"></i></button>
          </div>
        </div>

        <div class="check-wrap">
          <input type="checkbox" id="rememberMe"/>
          <label for="rememberMe">Remember me on this device</label>
        </div>

        <button class="btn-auth" id="btnLogin" onclick="doLogin()">
          <i class="bi bi-box-arrow-in-right me-2"></i> Sign In to FarmLog
        </button>

        <div class="switch-link">
          Don't have an account? <a onclick="switchTab('signup')">Create one free →</a>
        </div>
      </div>

      <div class="form-section" id="signupForm">
        <div class="form-head">
          <h3>Join FarmLog 🌱</h3>
          <p>Create your free farmer account</p>
        </div>

        <div class="inp-row">
          <div class="inp-group">
            <label class="inp-label">Full Name *</label>
            <div class="inp-wrap">
              <input class="inp-field" type="text" id="regName" placeholder="Ahmad Khan" autocomplete="name"/>
              <i class="bi bi-person inp-icon"></i>
            </div>
          </div>
          <div class="inp-group">
            <label class="inp-label">Phone Number</label>
            <div class="inp-wrap">
              <input class="inp-field" type="tel" id="regPhone" placeholder="03001234567"/>
              <i class="bi bi-phone inp-icon"></i>
            </div>
          </div>
        </div>

        <div class="inp-group">
          <label class="inp-label">Farm Name</label>
          <div class="inp-wrap">
            <input class="inp-field" type="text" id="regFarm" placeholder="e.g. Green Valley Farm, Sahiwal"/>
            <i class="bi bi-house-heart inp-icon"></i>
          </div>
        </div>

        <div class="inp-group">
          <label class="inp-label">Email Address *</label>
          <div class="inp-wrap">
            <input class="inp-field" type="email" id="regEmail" placeholder="you@example.com" autocomplete="email"/>
            <i class="bi bi-envelope inp-icon"></i>
          </div>
        </div>

        <div class="inp-row">
          <div class="inp-group">
            <label class="inp-label">Password *</label>
            <div class="inp-wrap">
              <input class="inp-field" type="password" id="regPass" placeholder="Min 6 chars" oninput="checkStrength(this.value)" style="padding-right:44px;"/>
              <i class="bi bi-lock inp-icon"></i>
              <button class="inp-toggle" type="button" onclick="togglePw('regPass',this)"><i class="bi bi-eye"></i></button>
            </div>
            <div class="pw-strength">
              <div class="pw-bars">
                <div class="pw-bar" id="b1"></div><div class="pw-bar" id="b2"></div>
                <div class="pw-bar" id="b3"></div><div class="pw-bar" id="b4"></div>
              </div>
              <div class="pw-text" id="pwText">Enter a password</div>
            </div>
          </div>
          <div class="inp-group">
            <label class="inp-label">Confirm Password *</label>
            <div class="inp-wrap">
              <input class="inp-field" type="password" id="regConfirm" placeholder="Repeat password" style="padding-right:44px;"/>
              <i class="bi bi-shield-lock inp-icon"></i>
              <button class="inp-toggle" type="button" onclick="togglePw('regConfirm',this)"><i class="bi bi-eye"></i></button>
            </div>
          </div>
        </div>

        <div class="check-wrap">
          <input type="checkbox" id="agreeTerms"/>
          <label for="agreeTerms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
        </div>

        <button class="btn-auth" id="btnSignup" onclick="doSignup()">
          <i class="bi bi-person-plus me-2"></i> Create My Farm Account
        </button>

        <div class="switch-link">
          Already have an account? <a onclick="switchTab('login')">Sign in →</a>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="toast-farm" id="toast">
  <i class="bi bi-check-circle-fill" style="color:var(--lime);font-size:1.1rem;"></i>
  <span id="toastMsg">Done!</span>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ── Floating seeds animation ──────────────────────────────────────────────────
const seedEmojis = ['🌾','🌱','🍃','🌿','🌻','🌽','🍀','🌼'];
const container  = document.getElementById('seedsContainer');
function spawnSeed() {
  const el = document.createElement('div');
  el.className = 'seed';
  el.textContent = seedEmojis[Math.floor(Math.random() * seedEmojis.length)];
  el.style.left = Math.random() * 100 + 'vw';
  el.style.fontSize = (0.9 + Math.random() * 1.2) + 'rem';
  const dur = 8 + Math.random() * 12;
  el.style.animationDuration = dur + 's';
  el.style.animationDelay = Math.random() * 4 + 's';
  container.appendChild(el);
  setTimeout(() => el.remove(), (dur + 4) * 1000);
}
setInterval(spawnSeed, 1200);
for (let i = 0; i < 8; i++) setTimeout(spawnSeed, i * 400);

// ── Tab switch ────────────────────────────────────────────────────────────────
function switchTab(tab) {
  const isLogin = tab === 'login';
  document.getElementById('tabSlider').classList.toggle('right', !isLogin);
  document.getElementById('tabLogin').classList.toggle('active', isLogin);
  document.getElementById('tabSignup').classList.toggle('active', !isLogin);
  document.getElementById('loginForm').classList.toggle('active', isLogin);
  document.getElementById('signupForm').classList.toggle('active', !isLogin);
  hideAlert();
}

// ── Password toggle ───────────────────────────────────────────────────────────
function togglePw(id, btn) {
  const inp = document.getElementById(id);
  const showing = inp.type === 'text';
  inp.type = showing ? 'password' : 'text';
  btn.innerHTML = showing ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
}

// ── Password strength ─────────────────────────────────────────────────────────
function checkStrength(pw) {
  const bars = ['b1','b2','b3','b4'];
  const txt  = document.getElementById('pwText');
  bars.forEach(b => { document.getElementById(b).className = 'pw-bar'; });
  if (!pw) { txt.textContent = 'Enter a password'; return; }
  let score = 0;
  if (pw.length >= 6)  score++;
  if (pw.length >= 10) score++;
  if (/[A-Z]/.test(pw) && /[0-9]/.test(pw)) score++;
  if (/[^A-Za-z0-9]/.test(pw)) score++;
  const labels = ['','Weak','Fair','Good','Strong'];
  const cls    = ['','weak','fair','good','strong'];
  for (let i = 0; i < score; i++) document.getElementById(bars[i]).classList.add(cls[score]);
  txt.textContent = 'Strength: ' + (labels[score] || 'Very weak');
}

// ── Alert ─────────────────────────────────────────────────────────────────────
function showAlert(msg, type = 'error') {
  const el = document.getElementById('authAlert');
  el.className = 'auth-alert show ' + type;
  document.getElementById('alertMsg').textContent = msg;
  el.querySelector('i').className = type === 'error' ? 'bi bi-exclamation-circle-fill' : 'bi bi-check-circle-fill';
}
function hideAlert() {
  document.getElementById('authAlert').className = 'auth-alert';
}

// ── Toast ─────────────────────────────────────────────────────────────────────
function showToast(msg) {
  const t = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3000);
}

// ── Loading state ─────────────────────────────────────────────────────────────
function setLoading(btnId, loading, label) {
  const btn = document.getElementById(btnId);
  btn.disabled = loading;
  btn.innerHTML = loading
    ? '<span class="spinner"></span> Please wait...'
    : label;
}

// ── LOGIN ─────────────────────────────────────────────────────────────────────
function doLogin() {
  hideAlert();
  const email = document.getElementById('loginEmail').value.trim();
  const pass  = document.getElementById('loginPass').value;
  if (!email || !pass) { showAlert('Please fill in all fields.'); return; }

  setLoading('btnLogin', true, '');
  const fd = new FormData();
  fd.append('action','login'); fd.append('email',email); fd.append('password',pass);

  fetch('auth.php', {method:'POST', body:fd})
    .then(r => r.json())
    .then(data => {
      setLoading('btnLogin', false, '<i class="bi bi-box-arrow-in-right me-2"></i> Sign In to FarmLog');
      if (data.success) {
        showAlert('Login successful! Redirecting...', 'success');
        showToast('Welcome back! 🌾');
        
        // ✅ FIXED PATH FOR LOGIN: absolute path lagaya hai dashboard.php ka
        setTimeout(() => {
          window.location.href = "/Agriculture_Form/dashboard.php";
        }, 1200);
      } else {
        showAlert(data.message);
      }
    })
    .catch(() => {
      setLoading('btnLogin', false, '<i class="bi bi-box-arrow-in-right me-2"></i> Sign In to FarmLog');
      showAlert('Server error. Make sure PHP is running.');
    });
}

// ── SIGNUP ────────────────────────────────────────────────────────────────────
function doSignup() {
  hideAlert();

  // Check terms
  if (!document.getElementById('agreeTerms').checked) {
    showAlert('Please agree to the Terms of Service.');
    return;
  }

  // Password check
  const pass = document.getElementById('regPass').value;
  const confirm = document.getElementById('regConfirm').value;

  if (pass !== confirm) {
    showAlert('Passwords do not match.');
    return;
  }

  setLoading('btnSignup', true, '');

  const fd = new FormData();
  fd.append('action', 'register');
  fd.append('full_name', document.getElementById('regName').value.trim());
  fd.append('email', document.getElementById('regEmail').value.trim());
  fd.append('phone', document.getElementById('regPhone').value.trim());
  fd.append('farm_name', document.getElementById('regFarm').value.trim());
  fd.append('password', pass);
  fd.append('confirm_password', confirm);

  fetch('auth.php', {
    method: 'POST',
    body: fd
  })
    .then(r => r.json())
    .then(data => {

      console.log("Server response:", data); // 🔍 debug line

      setLoading(
        'btnSignup',
        false,
        '<i class="bi bi-person-plus me-2"></i> Create My Farm Account'
      );

      if (data.success) {
        showAlert('Account created! 🎉 Redirecting...', 'success');
        showToast('Welcome to FarmLog! 🌱');

        // ✅ FIXED PATH FOR SIGNUP: absolute path laga diya hai
        setTimeout(() => {
          window.location.href = "/Agriculture_Form/dashboard.php";
        }, 1400);

      } else {
        showAlert(data.message || 'Signup failed.');
      }
    })
    .catch(() => {
      setLoading(
        'btnSignup',
        false,
        '<i class="bi bi-person-plus me-2"></i> Create My Farm Account'
      );
      showAlert('Server error. Make sure PHP is running.');
    });
}

// ── Enter key support ─────────────────────────────
document.addEventListener('keydown', e => {
  if (e.key !== 'Enter') return;

  if (document.getElementById('loginForm').classList.contains('active')) {
    doLogin();
  } else {
    doSignup();
  }
});
</script>
</body>
</html>