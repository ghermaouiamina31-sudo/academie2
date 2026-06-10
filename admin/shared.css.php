:root{
  --bg:#f5efe6;
  --bg2:#ede4d3;
  --bg3:#e4d9c6;
  --gold:#c8a96e;
  --gold-dark:#a07840;
  --gold-light:#f0e0c0;
  --dark:#1a1208;
  --dark2:#2d2010;
  --text:#1a1208;
  --text2:#3d3020;
  --muted:#7a6a50;
  --border:#ddd0b8;
  --border2:#ccc0a0;
  --white:#ffffff;
  --card-bg:#ffffff;
  --shadow-sm:0 2px 8px rgba(26,18,8,.06);
  --shadow:0 4px 16px rgba(26,18,8,.08);
  --shadow-lg:0 8px 32px rgba(26,18,8,.12);
  --radius:14px;
  --radius-sm:10px;
}

*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;padding-top:72px}

/* ═══════════════════════
   NAVBAR
═══════════════════════ */
.navbar{
  position:fixed;top:0;left:0;right:0;height:72px;
  background:var(--dark);
  border-bottom:1px solid rgba(255,255,255,.06);
  z-index:1000;
  box-shadow:0 2px 20px rgba(0,0,0,.3);
}
.navbar-inner{
  max-width:1400px;margin:0 auto;
  height:100%;
  display:flex;align-items:center;
  padding:0 24px;
  gap:8px;
}
.navbar-brand{display:flex;align-items:center;gap:12px;text-decoration:none;margin-right:24px;flex-shrink:0}
.brand-logo{height:40px;filter:brightness(0) invert(1);opacity:.9}
.brand-text{display:flex;flex-direction:column}
.brand-name{font-family:'Playfair Display',serif;font-size:1rem;font-weight:700;color:white;line-height:1.1}
.brand-sub{font-size:.6rem;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:1.5px;font-weight:400}
.navbar-nav{display:flex;align-items:center;gap:2px;flex:1}
.nav-link{
  display:flex;align-items:center;gap:6px;
  padding:8px 14px;border-radius:8px;
  font-size:.82rem;font-weight:500;
  color:rgba(255,255,255,.6);
  text-decoration:none;background:none;border:none;cursor:pointer;
  transition:all .2s;white-space:nowrap;
  position:relative;
}
.nav-link:hover{background:rgba(255,255,255,.07);color:rgba(255,255,255,.9)}
.nav-link.active{background:rgba(200,169,110,.15);color:var(--gold)}
.nav-link i{font-size:.9rem}
.nav-dot{width:7px;height:7px;border-radius:50%;background:#ef4444;position:absolute;top:6px;right:6px}
.nav-dropdown{position:relative}
.dropdown-toggle{user-select:none}
.dropdown-menu{
  position:absolute;top:calc(100% + 8px);left:0;
  background:var(--dark2);
  border:1px solid rgba(255,255,255,.08);
  border-radius:var(--radius-sm);
  min-width:200px;
  box-shadow:0 8px 32px rgba(0,0,0,.4);
  opacity:0;visibility:hidden;transform:translateY(-8px);
  transition:all .2s;
  z-index:100;overflow:hidden;
}
.nav-dropdown:hover .dropdown-menu{opacity:1;visibility:visible;transform:translateY(0)}
.dropdown-item{
  display:flex;align-items:center;gap:10px;
  padding:10px 16px;
  color:rgba(255,255,255,.65);
  font-size:.83rem;font-weight:500;
  text-decoration:none;
  transition:all .15s;
}
.dropdown-item:hover{background:rgba(255,255,255,.06);color:white}
.dropdown-item.active{color:var(--gold)}
.dropdown-item i{font-size:.9rem;width:16px;text-align:center}
.dd-badge{margin-left:auto;background:#ef4444;color:white;border-radius:50px;padding:1px 7px;font-size:.63rem;font-weight:700}
.navbar-right{display:flex;align-items:center;gap:8px;margin-left:auto;flex-shrink:0}
.navbar-notif{
  position:relative;width:38px;height:38px;
  background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);
  border-radius:9px;display:flex;align-items:center;justify-content:center;
  color:rgba(255,255,255,.65);text-decoration:none;transition:.2s;
}
.navbar-notif:hover{background:rgba(255,255,255,.1);color:white}
.notif-count{
  position:absolute;top:4px;right:4px;
  width:16px;height:16px;border-radius:50%;
  background:#ef4444;color:white;
  font-size:.58rem;font-weight:700;
  display:flex;align-items:center;justify-content:center;
  border:2px solid var(--dark);
}
.navbar-admin{display:flex;align-items:center;gap:8px;padding:6px 10px;border-radius:9px;background:rgba(255,255,255,.04)}
.admin-ava{
  width:30px;height:30px;border-radius:50%;
  background:linear-gradient(135deg,var(--gold),var(--gold-dark));
  display:flex;align-items:center;justify-content:center;
  font-family:'Playfair Display',serif;font-size:.9rem;font-weight:700;color:white;
}
.admin-nm{font-size:.8rem;font-weight:600;color:white;display:block}
.admin-rl{font-size:.62rem;color:rgba(255,255,255,.3);display:block;text-transform:uppercase;letter-spacing:.8px}
.navbar-logout{
  width:38px;height:38px;
  background:rgba(239,68,68,.08);border:1px solid rgba(239,68,68,.15);
  border-radius:9px;display:flex;align-items:center;justify-content:center;
  color:rgba(239,68,68,.7);text-decoration:none;transition:.2s;
}
.navbar-logout:hover{background:rgba(239,68,68,.15);color:#ef4444}

/* ═══════════════════════
   PAGE LAYOUT
═══════════════════════ */
.page-content{max-width:1400px;margin:0 auto;padding:28px 24px}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.page-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;color:var(--dark)}
.page-sub{font-size:.82rem;color:var(--muted);margin-top:3px}
.page-date{display:flex;align-items:center;gap:7px;font-size:.8rem;color:var(--muted);background:var(--white);padding:8px 16px;border-radius:50px;border:1px solid var(--border)}
.page-date i{color:var(--gold)}

/* ═══════════════════════
   STATS GRID
═══════════════════════ */
.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
.stat-card{
  background:var(--card-bg);
  border-radius:var(--radius);
  padding:18px;
  border:1px solid var(--border);
  display:flex;align-items:center;gap:14px;
  transition:all .2s;
  position:relative;overflow:hidden;
  box-shadow:var(--shadow-sm);
}
.stat-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:2.5px;background:var(--accent,var(--gold))}
.stat-card:hover{transform:translateY(-2px);box-shadow:var(--shadow)}
.stat-icon{width:46px;height:46px;border-radius:11px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat-icon i{font-size:1.15rem}
.stat-body{flex:1}
.stat-num{font-family:'Playfair Display',serif;font-size:1.9rem;font-weight:700;color:var(--dark);line-height:1}
.stat-label{font-size:.75rem;color:var(--muted);margin-top:3px;font-weight:500}
.stat-trend{font-size:.67rem;font-weight:600;padding:3px 8px;border-radius:50px;flex-shrink:0;white-space:nowrap}

/* ═══════════════════════
   CARDS
═══════════════════════ */
.card{background:var(--card-bg);border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow-sm);overflow:hidden}
.card-head{
  padding:16px 20px;
  display:flex;align-items:center;justify-content:space-between;
  border-bottom:1px solid var(--border);
  background:var(--white);
}
.card-title{font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:700;color:var(--dark);display:flex;align-items:center;gap:8px}
.card-title i{color:var(--gold);font-size:.9rem}
.card-link{font-size:.78rem;color:var(--gold-dark);font-weight:600;text-decoration:none;display:flex;align-items:center;gap:4px;transition:.2s}
.card-link:hover{color:var(--dark)}
.card-body{padding:18px}
.card-body.p0{padding:0}

/* DASH GRID */
.dash-grid{display:grid;grid-template-columns:1.6fr 1fr;gap:20px}
.dash-right{display:flex;flex-direction:column;gap:20px}

/* RÉPARTITION */
.rep-item{margin-bottom:14px}
.rep-item:last-child{margin-bottom:0}
.rep-top{display:flex;align-items:center;gap:8px;margin-bottom:7px}
.rep-dot{width:9px;height:9px;border-radius:50%;flex-shrink:0}
.rep-label{flex:1;font-size:.82rem;color:var(--text2)}
.rep-val{font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;color:var(--dark)}
.rep-bar{height:5px;background:var(--bg2);border-radius:3px;overflow:hidden}

/* MESSAGES */
.msg-item{display:flex;align-items:center;gap:12px;padding:12px 18px;border-bottom:1px solid var(--border);transition:.15s}
.msg-item:last-child{border-bottom:none}
.msg-item:hover{background:var(--bg)}
.msg-item.unread{background:#fffdf8}
.msg-avatar{width:36px;height:36px;border-radius:50%;background:var(--bg2);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.msg-avatar i{color:var(--gold-dark);font-size:.9rem}
.msg-content{flex:1;min-width:0}
.msg-name{font-size:.83rem;font-weight:600;color:var(--dark);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.msg-text{font-size:.74rem;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.msg-time{font-size:.7rem;color:var(--muted);flex-shrink:0}

/* ═══════════════════════
   TABLE
═══════════════════════ */
.data-table{width:100%;border-collapse:collapse}
.data-table th{
  padding:10px 18px;
  text-align:left;
  font-size:.67rem;font-weight:700;
  text-transform:uppercase;letter-spacing:1px;
  color:var(--muted);
  background:var(--bg);
  border-bottom:1px solid var(--border);
}
.data-table td{padding:13px 18px;border-bottom:1px solid var(--border);font-size:.83rem;vertical-align:middle}
.data-table tr:last-child td{border-bottom:none}
.data-table tr:hover td{background:#faf7f2}
.td-name{font-weight:600;color:var(--dark)}
.td-sub{font-size:.72rem;color:var(--muted);margin-top:1px}
.td-muted{color:var(--muted);font-size:.8rem}
.td-sm{font-size:.75rem}
.td-empty{text-align:center;color:var(--muted);padding:32px;font-size:.85rem}

/* ═══════════════════════
   BADGES
═══════════════════════ */
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:50px;font-size:.7rem;font-weight:600}
.badge.success{background:#f0fdf4;color:#166534}
.badge.warning{background:#fffbeb;color:#b45309}
.badge.danger{background:#fef2f2;color:#dc2626}
.badge.info{background:#eff6ff;color:#1d4e89}
.badge.neutral{background:var(--bg2);color:var(--muted)}

/* ═══════════════════════
   FILTERS BAR
═══════════════════════ */
.filters-bar{display:flex;align-items:center;gap:10px;margin-bottom:18px;flex-wrap:wrap}
.filter-btn{
  padding:7px 16px;border-radius:50px;
  border:1.5px solid var(--border);
  background:var(--white);
  font-size:.8rem;font-weight:500;
  color:var(--muted);cursor:pointer;
  text-decoration:none;transition:.2s;
  display:flex;align-items:center;gap:6px;
}
.filter-btn:hover{border-color:var(--gold);color:var(--gold-dark)}
.filter-btn.active{background:var(--dark);color:white;border-color:var(--dark)}
.search-wrap{margin-left:auto;display:flex;align-items:center;gap:8px;background:var(--white);border:1.5px solid var(--border);border-radius:50px;padding:7px 14px}
.search-wrap i{color:var(--muted);font-size:.9rem}
.search-wrap input{border:none;background:none;outline:none;font-family:'Inter',sans-serif;font-size:.83rem;color:var(--text);width:180px}

/* ═══════════════════════
   BUTTONS
═══════════════════════ */
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:var(--radius-sm);font-family:'Inter',sans-serif;font-size:.83rem;font-weight:500;cursor:pointer;border:none;transition:.2s;text-decoration:none;white-space:nowrap}
.btn-primary{background:var(--dark);color:white}
.btn-primary:hover{background:var(--dark2);transform:translateY(-1px);box-shadow:0 4px 12px rgba(26,18,8,.2)}
.btn-gold{background:linear-gradient(135deg,var(--gold),var(--gold-dark));color:white}
.btn-gold:hover{transform:translateY(-1px);box-shadow:0 4px 14px rgba(200,169,110,.3)}
.btn-outline{background:white;border:1.5px solid var(--border);color:var(--text2)}
.btn-outline:hover{border-color:var(--gold);color:var(--gold-dark)}
.btn-danger{background:#fef2f2;border:1.5px solid #fecaca;color:#dc2626}
.btn-danger:hover{background:#dc2626;color:white;border-color:#dc2626}
.btn-success{background:#f0fdf4;border:1.5px solid #bbf7d0;color:#166534}
.btn-success:hover{background:#166534;color:white;border-color:#166534}
.btn-sm{padding:6px 12px;font-size:.76rem}
.btn-group{display:flex;gap:6px;flex-wrap:wrap}

/* ═══════════════════════
   MODAL
═══════════════════════ */
.modal{display:none;position:fixed;inset:0;background:rgba(26,18,8,.6);z-index:2000;align-items:center;justify-content:center;backdrop-filter:blur(4px)}
.modal.open{display:flex;animation:modalIn .2s ease}
@keyframes modalIn{from{opacity:0}to{opacity:1}}
.modal-card{
  background:var(--white);border-radius:18px;
  padding:32px;width:100%;max-width:520px;
  max-height:90vh;overflow-y:auto;
  box-shadow:0 24px 64px rgba(0,0,0,.2);
  animation:modalCardIn .25s cubic-bezier(.16,1,.3,1);
}
@keyframes modalCardIn{from{opacity:0;transform:translateY(20px) scale(.97)}to{opacity:1;transform:translateY(0) scale(1)}}
.modal-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px}
.modal-title{font-family:'Playfair Display',serif;font-size:1.15rem;font-weight:700;color:var(--dark)}
.modal-close{width:32px;height:32px;border-radius:8px;border:none;background:var(--bg);color:var(--muted);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:.2s}
.modal-close:hover{background:var(--bg2);color:var(--dark)}
.modal-footer{display:flex;gap:10px;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid var(--border)}

/* FORM */
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.form-field{display:flex;flex-direction:column;gap:6px;margin-bottom:14px}
.form-field label{font-size:.71rem;font-weight:600;text-transform:uppercase;letter-spacing:.7px;color:var(--text2);display:flex;align-items:center;gap:6px}
.form-field label i{color:var(--gold);font-size:.8rem}
.form-field input,.form-field select,.form-field textarea{
  padding:10px 13px;
  border:1.5px solid var(--border);
  border-radius:var(--radius-sm);
  font-family:'Inter',sans-serif;
  font-size:.87rem;color:var(--text);
  background:#faf8f4;outline:none;
  transition:.2s;
}
.form-field input:focus,.form-field select:focus,.form-field textarea:focus{
  border-color:var(--gold);background:white;
  box-shadow:0 0 0 3px rgba(200,169,110,.1);
}
.form-field textarea{resize:vertical;min-height:80px}
.req{color:#ef4444}

/* ═══════════════════════
   ALERTS
═══════════════════════ */
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;border-radius:var(--radius-sm);padding:11px 16px;margin-bottom:16px;display:flex;align-items:center;gap:8px;font-size:.83rem;animation:slideDown .3s ease}
@keyframes slideDown{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}

/* ═══════════════════════
   EMPTY STATE
═══════════════════════ */
.empty-state{text-align:center;padding:60px 20px;color:var(--muted)}
.empty-state i{font-size:2.5rem;display:block;margin-bottom:14px;color:var(--border2)}
.empty-state p{font-size:.88rem}

/* ═══════════════════════
   RESPONSIVE
═══════════════════════ */
@media(max-width:1200px){.stats-grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:900px){.dash-grid,.form-row{grid-template-columns:1fr}}
@media(max-width:768px){.navbar-nav{display:none}.stats-grid{grid-template-columns:1fr 1fr}}