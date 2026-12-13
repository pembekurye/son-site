*{margin:0;padding:0;box-sizing:border-box;}
body{background:#0d0d1a;color:#c8c8d8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;font-size:14px;min-height:100vh;}
a{text-decoration:none;color:inherit;}

/* SIDEBAR */
.sidebar{width:220px;background:#12121f;border-right:1px solid rgba(255,255,255,.06);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:100;transition:transform .3s;}
.sidebar.collapsed{transform:translateX(-220px);}
.sidebar-logo{padding:20px 18px;display:flex;align-items:center;gap:10px;border-bottom:1px solid rgba(255,255,255,.06);}
.sidebar-logo i{font-size:22px;color:#6c5ffc;}
.sidebar-logo span{font-size:16px;font-weight:700;color:#e8e8f0;}
.sidebar-nav{flex:1;padding:12px 0;overflow-y:auto;}
.nav-section{padding:8px 18px 4px;font-size:10px;font-weight:700;color:#444;text-transform:uppercase;letter-spacing:1px;}
.nav-item{display:flex;align-items:center;gap:10px;padding:10px 18px;color:#888;transition:background .2s,color .2s;cursor:pointer;}
.nav-item:hover,.nav-item.active{background:rgba(108,95,252,.12);color:#e8e8f0;}
.nav-item.active{border-left:3px solid #6c5ffc;}
.nav-item i{width:18px;text-align:center;font-size:14px;}
.sidebar-footer{padding:14px 18px;border-top:1px solid rgba(255,255,255,.06);}
.sidebar-footer a{display:flex;align-items:center;gap:8px;color:#666;font-size:13px;transition:color .2s;}
.sidebar-footer a:hover{color:#ff6b6b;}

/* MAIN */
.main{margin-left:220px;min-height:100vh;display:flex;flex-direction:column;transition:margin-left .3s;}
.main.expanded{margin-left:0;}

/* TOPBAR */
.topbar{background:#12121f;border-bottom:1px solid rgba(255,255,255,.06);padding:0 24px;height:56px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.topbar-left{display:flex;align-items:center;gap:12px;}
.topbar-toggle{background:none;border:none;color:#888;font-size:18px;cursor:pointer;padding:6px;border-radius:6px;transition:background .2s,color .2s;}
.topbar-toggle:hover{background:rgba(255,255,255,.06);color:#e8e8f0;}
.topbar-right{display:flex;align-items:center;gap:12px;}
.topbar-user{font-size:13px;color:#888;}
.topbar-user span{color:#6c5ffc;font-weight:600;}

/* CONTENT */
.content{padding:24px;flex:1;}
.page-title{font-size:20px;font-weight:700;color:#e8e8f0;margin-bottom:20px;}

/* STATS */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;}
.stat-card{background:#1a1a2e;border:1px solid rgba(255,255,255,.06);border-radius:12px;padding:20px;display:flex;align-items:center;gap:16px;}
.stat-icon{width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
.stat-num{font-size:24px;font-weight:700;color:#e8e8f0;line-height:1;}
.stat-label{font-size:12px;color:#666;margin-top:4px;}

/* CARD */
.card{background:#1a1a2e;border:1px solid rgba(255,255,255,.06);border-radius:12px;overflow:hidden;}
.card-header{padding:14px 20px;border-bottom:1px solid rgba(255,255,255,.06);font-weight:600;color:#e8e8f0;display:flex;align-items:center;gap:8px;}
.card-header i{color:#6c5ffc;}
.card-body{padding:20px;}

/* FORM */
.form-row{display:flex;flex-wrap:wrap;gap:14px;align-items:flex-start;}
.form-group{display:flex;flex-direction:column;gap:6px;flex:1;min-width:200px;}
.form-group label{font-size:11px;font-weight:600;color:#888;text-transform:uppercase;letter-spacing:.5px;}
.form-group input,.form-group select,.form-group textarea{background:#12121f;border:1px solid #2a2a3e;border-radius:8px;padding:10px 12px;color:#e8e8f0;font-size:13px;outline:none;transition:border-color .2s;font-family:inherit;}
.form-group input:focus,.form-group select:focus,.form-group textarea:focus{border-color:#6c5ffc;}
.form-group input::placeholder{color:#444;}
.form-group select option{background:#1a1a2e;}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 16px;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;transition:opacity .2s,transform .1s;font-family:inherit;}
.btn:hover{opacity:.85;transform:translateY(-1px);}
.btn:active{transform:translateY(0);}
.btn-primary{background:linear-gradient(135deg,#6c5ffc,#5a4fd9);color:#fff;}
.btn-secondary{background:rgba(255,255,255,.08);color:#c8c8d8;border:1px solid rgba(255,255,255,.1);}
.btn-danger{background:linear-gradient(135deg,#dc3545,#c82333);color:#fff;}
.btn-success{background:linear-gradient(135deg,#28a745,#218838);color:#fff;}
.btn-warning{background:linear-gradient(135deg,#fd7e14,#e96b00);color:#fff;}
.btn-info{background:linear-gradient(135deg,#17a2b8,#138496);color:#fff;}
.btn-sm{padding:6px 12px;font-size:12px;}

/* TABLE */
.table-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;}
thead tr{background:rgba(255,255,255,.03);}
th{padding:10px 14px;text-align:left;font-size:11px;font-weight:700;color:#666;text-transform:uppercase;letter-spacing:.5px;border-bottom:1px solid rgba(255,255,255,.06);white-space:nowrap;}
td{padding:10px 14px;border-bottom:1px solid rgba(255,255,255,.04);vertical-align:middle;}
tr:hover td{background:rgba(255,255,255,.02);}
.badge{display:inline-block;padding:3px 8px;border-radius:4px;font-size:11px;font-weight:600;}
.badge-success{background:rgba(40,167,69,.2);color:#28a745;}
.badge-danger{background:rgba(220,53,69,.2);color:#dc3545;}
.badge-warning{background:rgba(253,126,20,.2);color:#fd7e14;}
.badge-info{background:rgba(23,162,184,.2);color:#17a2b8;}
.badge-purple{background:rgba(108,95,252,.2);color:#6c5ffc;}
.badge-gray{background:rgba(255,255,255,.08);color:#888;}

/* COPY */
.copy-cell{cursor:pointer;padding:2px 6px;border-radius:4px;font-family:'Courier New',monospace;font-weight:700;transition:background .2s;}
.copy-cell:hover{background:rgba(108,95,252,.2);}

/* STATUS DOT */
.dot{display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:6px;}
.dot-green{background:#28a745;box-shadow:0 0 6px #28a745;}
.dot-red{background:#dc3545;}
.dot-gray{background:#555;}

/* TOAST */
.toast{position:fixed;bottom:20px;right:20px;background:#28a745;color:#fff;padding:10px 20px;border-radius:8px;font-size:13px;font-weight:600;z-index:9999;opacity:0;transform:translateY(20px);transition:opacity .3s,transform .3s;pointer-events:none;}
.toast.show{opacity:1;transform:translateY(0);}

/* MODAL */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:1000;align-items:center;justify-content:center;padding:20px;}
.modal-overlay.open{display:flex;}
.modal{background:#1a1a2e;border:1px solid rgba(255,255,255,.08);border-radius:14px;width:100%;max-width:600px;max-height:90vh;overflow-y:auto;}
.modal-header{padding:16px 20px;border-bottom:1px solid rgba(255,255,255,.06);display:flex;align-items:center;justify-content:space-between;}
.modal-header h3{font-size:15px;font-weight:700;color:#e8e8f0;}
.modal-close{background:none;border:none;color:#666;font-size:18px;cursor:pointer;padding:4px;border-radius:4px;transition:color .2s;}
.modal-close:hover{color:#ff6b6b;}
.modal-body{padding:20px;}
.modal-footer{padding:14px 20px;border-top:1px solid rgba(255,255,255,.06);display:flex;justify-content:flex-end;gap:8px;}

/* ACTION BUTTONS */
.action-group{margin-bottom:12px;}
.action-group-title{font-size:11px;font-weight:700;color:#666;text-transform:uppercase;letter-spacing:.8px;margin-bottom:8px;padding-bottom:6px;border-bottom:1px solid rgba(255,255,255,.06);}
.action-btns{display:flex;flex-wrap:wrap;gap:6px;}

/* RESPONSIVE */
@media(max-width:768px){
  .sidebar{transform:translateX(-220px);}
  .sidebar.open{transform:translateX(0);}
  .main{margin-left:0;}
  .stats-grid{grid-template-columns:1fr 1fr;}
  .form-row{flex-direction:column;}
}
