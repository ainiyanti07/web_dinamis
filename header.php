/* assets/css/style.css */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --primary:   #2563eb;
  --primary-d: #1d4ed8;
  --success:   #16a34a;
  --danger:    #dc2626;
  --warn:      #d97706;
  --bg:        #f1f5f9;
  --sidebar:   #1e293b;
  --sidebar-t: #94a3b8;
  --text:      #1e293b;
  --muted:     #64748b;
  --border:    #e2e8f0;
  --white:     #ffffff;
  --radius:    8px;
  --shadow:    0 1px 3px rgba(0,0,0,.1);
}

body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); color: var(--text); font-size: 14px; }

/* LAYOUT */
.wrapper { display: flex; min-height: 100vh; }

/* SIDEBAR */
.sidebar {
  width: 230px; min-height: 100vh;
  background: var(--sidebar); color: #cbd5e1;
  display: flex; flex-direction: column;
  position: fixed; top: 0; left: 0; bottom: 0;
  overflow-y: auto;
}
.brand {
  display: flex; align-items: center; gap: .5rem;
  padding: 1.25rem 1rem; font-size: 1rem; font-weight: 700;
  color: #fff; border-bottom: 1px solid #334155;
}
.brand-icon { font-size: 1.4rem; }
.sidebar nav { padding: .5rem 0; }
.sidebar nav a {
  display: block; padding: .55rem 1rem; color: #94a3b8;
  text-decoration: none; border-left: 3px solid transparent;
  transition: all .15s;
}
.sidebar nav a:hover, .sidebar nav a.active {
  background: #334155; color: #fff; border-left-color: var(--primary);
}
.nav-label {
  font-size: .65rem; font-weight: 700; letter-spacing: .08em;
  color: #475569; padding: .9rem 1rem .3rem; text-transform: uppercase;
}

/* CONTENT */
.content { margin-left: 230px; flex: 1; display: flex; flex-direction: column; }
.topbar {
  background: var(--white); border-bottom: 1px solid var(--border);
  padding: .75rem 1.5rem; display: flex; align-items: center;
  justify-content: space-between; position: sticky; top: 0; z-index: 10;
}
.page-title { font-size: 1.1rem; font-weight: 700; }
.topbar-user { color: var(--muted); font-size: .85rem; }
.inner { padding: 1.5rem; }

/* CARDS */
.card {
  background: var(--white); border: 1px solid var(--border);
  border-radius: var(--radius); box-shadow: var(--shadow);
  padding: 1.25rem; margin-bottom: 1.25rem;
}
.card-title { font-weight: 700; font-size: .95rem; margin-bottom: 1rem; color: var(--text); }

/* STAT CARDS */
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
.stat-card {
  background: var(--white); border: 1px solid var(--border);
  border-radius: var(--radius); padding: 1rem 1.25rem;
  display: flex; align-items: center; gap: .85rem;
}
.stat-icon { font-size: 1.8rem; }
.stat-label { font-size: .75rem; color: var(--muted); }
.stat-val { font-size: 1.15rem; font-weight: 700; }
.stat-card.green  { border-left: 4px solid var(--success); }
.stat-card.red    { border-left: 4px solid var(--danger); }
.stat-card.blue   { border-left: 4px solid var(--primary); }
.stat-card.orange { border-left: 4px solid var(--warn); }

/* BUTTONS */
.btn {
  display: inline-flex; align-items: center; gap: .35rem;
  padding: .45rem .9rem; border-radius: 6px; border: none;
  font-size: .85rem; font-weight: 600; cursor: pointer; text-decoration: none;
  transition: filter .15s;
}
.btn:hover { filter: brightness(.9); }
.btn-primary   { background: var(--primary); color: #fff; }
.btn-success   { background: var(--success); color: #fff; }
.btn-danger    { background: var(--danger);  color: #fff; }
.btn-warn      { background: var(--warn);    color: #fff; }
.btn-secondary { background: #e2e8f0; color: var(--text); }
.btn-sm        { padding: .3rem .65rem; font-size: .78rem; }

/* FORMS */
.form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; }
.form-group { display: flex; flex-direction: column; gap: .3rem; }
.form-group label { font-size: .8rem; font-weight: 600; color: var(--muted); }
.form-group input,
.form-group select,
.form-group textarea {
  padding: .5rem .75rem; border: 1px solid var(--border);
  border-radius: 6px; font-size: .9rem; color: var(--text);
  outline: none; transition: border .15s;
}
.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus { border-color: var(--primary); }
.form-actions { display: flex; gap: .5rem; margin-top: .5rem; }

/* TABLES */
.table-wrap { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: .6rem .85rem; text-align: left; border-bottom: 1px solid var(--border); }
th { font-size: .75rem; font-weight: 700; color: var(--muted); background: #f8fafc; text-transform: uppercase; letter-spacing: .05em; }
tr:hover td { background: #f8fafc; }
.badge {
  display: inline-block; padding: .2rem .55rem;
  border-radius: 999px; font-size: .72rem; font-weight: 700;
}
.badge-success { background: #dcfce7; color: #166534; }
.badge-danger  { background: #fee2e2; color: #991b1b; }
.badge-warn    { background: #fef3c7; color: #92400e; }
.badge-info    { background: #dbeafe; color: #1e40af; }

/* STOK ALERT */
.stok-low { color: var(--danger); font-weight: 700; }

/* Auth pages */
.auth-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: var(--bg); }
.auth-box { background: var(--white); padding: 2rem 2.5rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,.1); width: 100%; max-width: 400px; }
.auth-logo { text-align: center; font-size: 2rem; margin-bottom: .5rem; }
.auth-title { text-align: center; font-size: 1.3rem; font-weight: 700; margin-bottom: 1.5rem; }
.auth-link { text-align: center; margin-top: 1rem; font-size: .85rem; color: var(--muted); }
.auth-link a { color: var(--primary); text-decoration: none; }

/* Print */
@media print {
  .sidebar, .topbar, .btn, .no-print { display: none !important; }
  .content { margin-left: 0 !important; }
  .inner { padding: 0 !important; }
}

/* Responsive */
@media (max-width: 768px) {
  .sidebar { display: none; }
  .content { margin-left: 0; }
}
