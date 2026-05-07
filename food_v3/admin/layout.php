<?php
// admin/layout.php - shared admin layout functions
function adminHead($title) {
    $siteUrl = defined('SITE_URL') ? SITE_URL : '';
    echo '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>' . htmlspecialchars($title) . ' &mdash; Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --sidebar-w:260px;
  --topbar-h:64px;
  --primary:#16a34a;
  --primary-d:#15803d;
  --primary-l:#dcfce7;
  --accent:#ef4444;
  --warning:#f59e0b;
  --info:#3b82f6;
  --sidebar-bg:#0f172a;
  --sidebar-hover:rgba(255,255,255,.07);
  --sidebar-active:rgba(22,163,74,.2);
  --text:#1e293b;
  --text-m:#64748b;
  --text-l:#94a3b8;
  --border:#e2e8f0;
  --bg:#f8fafc;
  --card:#ffffff;
  --radius:12px;
  --shadow:0 1px 3px rgba(0,0,0,.08),0 4px 16px rgba(0,0,0,.06);
  --shadow-lg:0 8px 32px rgba(0,0,0,.12);
}
body{font-family:"Inter",sans-serif;background:var(--bg);color:var(--text);display:flex;min-height:100vh}
a{text-decoration:none;color:inherit}
img{max-width:100%}
button{cursor:pointer;font-family:inherit}

/* ── SIDEBAR ── */
.sidebar{width:var(--sidebar-w);background:var(--sidebar-bg);min-height:100vh;position:fixed;top:0;left:0;bottom:0;display:flex;flex-direction:column;z-index:300;transition:.3s}
.sidebar-logo{padding:20px 24px;border-bottom:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:12px}
.logo-icon{width:40px;height:40px;background:var(--primary);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;flex-shrink:0}
.logo-text{color:#fff;font-family:"Playfair Display",serif;font-size:15px;line-height:1.3}
.logo-sub{color:rgba(255,255,255,.4);font-size:11px;font-family:"Inter",sans-serif;font-weight:400}
.sidebar-nav{flex:1;overflow-y:auto;padding:16px 12px}
.nav-section{font-size:10px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:rgba(255,255,255,.3);padding:16px 12px 8px;margin-top:4px}
.nav-section:first-child{margin-top:0}
.nav-item{display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:8px;font-size:13.5px;font-weight:500;color:rgba(255,255,255,.6);transition:.2s;margin-bottom:2px;position:relative}
.nav-item:hover{background:var(--sidebar-hover);color:#fff}
.nav-item.active{background:var(--sidebar-active);color:#fff}
.nav-item .nav-icon{width:20px;text-align:center;font-size:15px;flex-shrink:0}
.nav-badge{background:var(--accent);color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:50px;margin-left:auto}
.nav-item.danger{color:rgba(239,68,68,.7)}
.nav-item.danger:hover{background:rgba(239,68,68,.1);color:#ef4444}
.sidebar-footer{padding:16px;border-top:1px solid rgba(255,255,255,.08)}
.sidebar-user{display:flex;align-items:center;gap:10px}
.user-avatar{width:36px;height:36px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:14px;flex-shrink:0}
.user-info .user-name{color:#fff;font-size:13px;font-weight:600}
.user-info .user-role{color:rgba(255,255,255,.4);font-size:11px}

/* ── MAIN CONTENT ── */
.admin-body{margin-left:var(--sidebar-w);flex:1;min-width:0;display:flex;flex-direction:column}
.topbar{height:var(--topbar-h);background:var(--card);border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;padding:0 28px;position:sticky;top:0;z-index:100}
.topbar-title h1{font-size:20px;font-weight:700;color:var(--text)}
.topbar-title p{font-size:12px;color:var(--text-m);margin-top:1px}
.topbar-right{display:flex;align-items:center;gap:12px}
.topbar-btn{width:38px;height:38px;border-radius:10px;border:1px solid var(--border);background:var(--card);display:flex;align-items:center;justify-content:center;color:var(--text-m);font-size:15px;position:relative;transition:.2s}
.topbar-btn:hover{background:var(--bg);color:var(--primary)}
.topbar-btn .badge{position:absolute;top:-3px;right:-3px;width:16px;height:16px;background:var(--accent);border-radius:50%;font-size:9px;font-weight:700;color:#fff;display:flex;align-items:center;justify-content:center}
.main-content{padding:28px;flex:1}

/* ── CARDS ── */
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px}
.page-header h2{font-size:22px;font-weight:700}
.page-header p{color:var(--text-m);font-size:13px;margin-top:2px}

.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:24px}
.stat-card{background:var(--card);border-radius:var(--radius);padding:20px;box-shadow:var(--shadow);display:flex;align-items:center;gap:16px;border:1px solid var(--border)}
.stat-icon{width:52px;height:52px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
.stat-value{font-size:26px;font-weight:700;line-height:1}
.stat-label{font-size:12px;color:var(--text-m);margin-top:4px}
.stat-change{font-size:11px;font-weight:600;margin-top:6px}
.stat-change.up{color:#16a34a}
.stat-change.down{color:#ef4444}

.card{background:var(--card);border-radius:var(--radius);box-shadow:var(--shadow);border:1px solid var(--border);overflow:hidden}
.card-header{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.card-header h3{font-size:15px;font-weight:700;display:flex;align-items:center;gap:8px}
.card-body{padding:20px}

/* ── TABLE ── */
.table-wrap{overflow-x:auto}
table.admin-table{width:100%;border-collapse:collapse}
.admin-table th{background:#f8fafc;padding:10px 16px;text-align:left;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text-m);border-bottom:1px solid var(--border);white-space:nowrap}
.admin-table td{padding:12px 16px;border-bottom:1px solid var(--border);font-size:13.5px;vertical-align:middle}
.admin-table tr:last-child td{border-bottom:none}
.admin-table tr:hover td{background:#fafafa}
.admin-table .food-thumb{width:46px;height:46px;border-radius:8px;object-fit:cover;border:1px solid var(--border)}
.admin-table .food-thumb-placeholder{width:46px;height:46px;border-radius:8px;background:var(--primary-l);display:flex;align-items:center;justify-content:center;font-size:20px;border:1px solid var(--border)}

/* ── BADGES / STATUS ── */
.badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:50px;font-size:11px;font-weight:700;text-transform:capitalize;white-space:nowrap}
.badge-pending{background:#fef3c7;color:#92400e}
.badge-confirmed{background:#dbeafe;color:#1e40af}
.badge-preparing{background:#ede9fe;color:#5b21b6}
.badge-ready{background:#d1fae5;color:#065f46}
.badge-delivered{background:#dcfce7;color:#15803d}
.badge-cancelled{background:#fee2e2;color:#991b1b}
.badge-active{background:#dcfce7;color:#15803d}
.badge-inactive{background:#fee2e2;color:#991b1b}
.badge-available{background:#dcfce7;color:#15803d}
.badge-unavailable{background:#fee2e2;color:#991b1b}
.badge-low{background:#fef3c7;color:#92400e}
.badge-ok{background:#dcfce7;color:#15803d}
.badge-admin{background:#fef3c7;color:#92400e}
.badge-customer{background:var(--primary-l);color:var(--primary-d)}

/* ── FORMS ── */
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.form-grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px}
.form-group{display:flex;flex-direction:column;gap:6px}
.form-group.full{grid-column:1/-1}
label.form-label{font-size:12px;font-weight:600;color:var(--text-m);text-transform:uppercase;letter-spacing:.5px}
input[type=text],input[type=email],input[type=number],input[type=password],input[type=tel],input[type=date],select,textarea{width:100%;padding:9px 12px;border:1.5px solid var(--border);border-radius:8px;font-family:inherit;font-size:13.5px;color:var(--text);background:#fff;transition:.2s;outline:none}
input:focus,select:focus,textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(22,163,74,.12)}
textarea{resize:vertical;min-height:80px}
.form-check{display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13.5px}
.form-check input[type=checkbox]{width:16px;height:16px;accent-color:var(--primary);flex-shrink:0}

/* ── BUTTONS ── */
.btn{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:8px;font-size:13.5px;font-weight:600;border:none;transition:.2s;cursor:pointer;white-space:nowrap;font-family:inherit}
.btn-primary{background:var(--primary);color:#fff}
.btn-primary:hover{background:var(--primary-d);transform:translateY(-1px)}
.btn-danger{background:#fee2e2;color:var(--accent)}
.btn-danger:hover{background:var(--accent);color:#fff}
.btn-ghost{background:var(--bg);border:1.5px solid var(--border);color:var(--text-m)}
.btn-ghost:hover{background:var(--border);color:var(--text)}
.btn-warning{background:#fef3c7;color:#92400e}
.btn-warning:hover{background:var(--warning);color:#fff}
.btn-info{background:#dbeafe;color:#1e40af}
.btn-info:hover{background:var(--info);color:#fff}
.btn-sm{padding:6px 12px;font-size:12px;border-radius:6px}
.btn-lg{padding:12px 24px;font-size:15px}
.btn-full{width:100%;justify-content:center}
.actions{display:flex;gap:6px;align-items:center}

/* ── ALERTS ── */
.alert{padding:12px 16px;border-radius:8px;font-size:13.5px;margin-bottom:16px;display:flex;align-items:center;gap:10px;font-weight:500}
.alert-success{background:#dcfce7;color:#15803d;border:1px solid #bbf7d0}
.alert-error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
.alert-warning{background:#fef3c7;color:#92400e;border:1px solid #fde68a}
.alert-info{background:#dbeafe;color:#1e40af;border:1px solid #bfdbfe}

/* ── SEARCH BAR ── */
.search-box{position:relative;display:inline-flex}
.search-box i{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--text-l);font-size:13px}
.search-box input{padding-left:32px;width:220px}
.filter-row{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px}

/* ── STATUS TABS ── */
.status-tabs{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:16px}
.status-tab{padding:6px 14px;border-radius:50px;font-size:12px;font-weight:600;border:1.5px solid var(--border);color:var(--text-m);background:var(--card);transition:.2s;cursor:pointer}
.status-tab:hover,.status-tab.active{background:var(--primary);color:#fff;border-color:var(--primary)}

/* ── MODAL ── */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:500;display:none;align-items:center;justify-content:center;padding:20px}
.modal-overlay.open{display:flex}
.modal{background:#fff;border-radius:16px;width:100%;max-width:600px;max-height:90vh;overflow-y:auto;box-shadow:var(--shadow-lg)}
.modal-header{padding:20px 24px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
.modal-header h3{font-size:17px;font-weight:700}
.modal-close{width:32px;height:32px;border-radius:8px;border:none;background:var(--bg);cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--text-m);font-size:16px;transition:.2s}
.modal-close:hover{background:var(--border)}
.modal-body{padding:24px}
.modal-footer{padding:16px 24px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:10px}

/* ── ORDER DETAIL ── */
.order-detail-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.detail-section h4{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;color:var(--text-m);margin-bottom:10px;padding-bottom:6px;border-bottom:1px solid var(--border)}
.detail-row{display:flex;justify-content:space-between;padding:5px 0;font-size:13.5px}
.detail-row span:first-child{color:var(--text-m)}
.detail-row span:last-child{font-weight:600}
.order-items-list{border:1px solid var(--border);border-radius:8px;overflow:hidden;margin-top:12px}
.order-item-row{display:flex;align-items:center;gap:12px;padding:10px 14px;border-bottom:1px solid var(--border)}
.order-item-row:last-child{border-bottom:none}
.order-item-img{width:40px;height:40px;border-radius:6px;object-fit:cover;background:var(--primary-l)}
.order-total-row{background:#f8fafc;padding:12px 14px;display:flex;justify-content:space-between;font-weight:700;font-size:15px;color:var(--primary)}

/* ── PROGRESS TRACKER ── */
.order-tracker{display:flex;align-items:center;gap:0;margin:16px 0}
.tracker-step{display:flex;flex-direction:column;align-items:center;flex:1;position:relative}
.tracker-step:not(:last-child)::after{content:"";position:absolute;top:14px;left:50%;width:100%;height:2px;background:var(--border);z-index:0}
.tracker-step.done:not(:last-child)::after{background:var(--primary)}
.tracker-dot{width:28px;height:28px;border-radius:50%;border:2px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;z-index:1;position:relative}
.tracker-step.done .tracker-dot{background:var(--primary);border-color:var(--primary);color:#fff}
.tracker-step.current .tracker-dot{background:#fff;border-color:var(--primary);color:var(--primary);box-shadow:0 0 0 4px rgba(22,163,74,.2)}
.tracker-label{font-size:10px;font-weight:600;color:var(--text-m);margin-top:5px;text-align:center}
.tracker-step.done .tracker-label,.tracker-step.current .tracker-label{color:var(--primary)}

/* ── CHARTS PLACEHOLDER ── */
.chart-bar-wrap{display:flex;align-items:flex-end;gap:8px;height:120px;padding:10px 0}
.chart-bar-item{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px}
.chart-bar{width:100%;background:var(--primary);border-radius:4px 4px 0 0;min-height:4px;transition:.8s}
.chart-label{font-size:10px;color:var(--text-m);font-weight:600}
.chart-val{font-size:10px;color:var(--primary);font-weight:700}

/* ── MISC ── */
.empty-state{padding:60px 20px;text-align:center;color:var(--text-m)}
.empty-state .empty-icon{font-size:48px;margin-bottom:12px}
.empty-state h3{font-size:16px;font-weight:700;margin-bottom:6px}
.divider{height:1px;background:var(--border);margin:16px 0}
.text-primary{color:var(--primary)}
.text-danger{color:var(--accent)}
.text-muted{color:var(--text-m)}
.font-bold{font-weight:700}
.food-img-preview{width:60px;height:60px;border-radius:8px;object-fit:cover;border:2px solid var(--border)}

@media(max-width:768px){
  .sidebar{transform:translateX(-100%)}
  .sidebar.open{transform:translateX(0)}
  .admin-body{margin-left:0}
  .form-grid,.form-grid-3{grid-template-columns:1fr}
  .order-detail-grid{grid-template-columns:1fr}
  .stats-grid{grid-template-columns:1fr 1fr}
}
</style>
';
}

function adminSidebar($active = '') {
    $url = SITE_URL;
    $pending = 0;
    try {
        $c = getDBConnection();
        $pending = $c->query("SELECT COUNT(*) as n FROM orders WHERE status='pending'")->fetch_assoc()['n'];
        $c->close();
    } catch(Exception $e) {}
    $name = $_SESSION['user_name'] ?? 'Admin';
    $initial = strtoupper(substr($name, 0, 1));
    echo '
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon"><i class="fas fa-utensils"></i></div>
    <div class="logo-text">Hotel FOS<div class="logo-sub">Admin Dashboard</div></div>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Overview</div>
    <a href="'.$url.'/admin/index.php" class="nav-item '.($active=='dashboard'?'active':'').'">
      <span class="nav-icon"><i class="fas fa-th-large"></i></span> Dashboard
    </a>

    <div class="nav-section">Orders</div>
    <a href="'.$url.'/admin/orders.php" class="nav-item '.($active=='orders'?'active':'').'">
      <span class="nav-icon"><i class="fas fa-receipt"></i></span> All Orders
      '.($pending > 0 ? '<span class="nav-badge">'.$pending.'</span>' : '').'
    </a>
    <a href="'.$url.'/admin/orders.php?status=pending" class="nav-item '.($active=='pending'?'active':'').'">
      <span class="nav-icon"><i class="fas fa-clock"></i></span> Pending Orders
    </a>

    <div class="nav-section">Menu Management</div>
    <a href="'.$url.'/admin/menu_items.php" class="nav-item '.($active=='menu'?'active':'').'">
      <span class="nav-icon"><i class="fas fa-utensils"></i></span> Menu Items
    </a>
    <a href="'.$url.'/admin/categories.php" class="nav-item '.($active=='cats'?'active':'').'">
      <span class="nav-icon"><i class="fas fa-tags"></i></span> Categories
    </a>
    <a href="'.$url.'/admin/inventory.php" class="nav-item '.($active=='inv'?'active':'').'">
      <span class="nav-icon"><i class="fas fa-boxes"></i></span> Inventory
    </a>

    <div class="nav-section">Customers</div>
    <a href="'.$url.'/admin/users.php" class="nav-item '.($active=='users'?'active':'').'">
      <span class="nav-icon"><i class="fas fa-users"></i></span> All Customers
    </a>

    <div class="nav-section">Analytics</div>
    <a href="'.$url.'/admin/reports.php" class="nav-item '.($active=='reports'?'active':'').'">
      <span class="nav-icon"><i class="fas fa-chart-bar"></i></span> Reports
    </a>

    <div class="nav-section">System</div>
    <a href="'.$url.'/index.php" class="nav-item" target="_blank">
      <span class="nav-icon"><i class="fas fa-external-link-alt"></i></span> View Website
    </a>
    <a href="'.$url.'/pages/logout.php" class="nav-item danger">
      <span class="nav-icon"><i class="fas fa-sign-out-alt"></i></span> Logout
    </a>
  </nav>
  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="user-avatar">'.$initial.'</div>
      <div class="user-info">
        <div class="user-name">'.htmlspecialchars($name).'</div>
        <div class="user-role">Administrator</div>
      </div>
    </div>
  </div>
</aside>';
}

function adminTopbar($title, $subtitle = '') {
    $pending = 0;
    try {
        $c = getDBConnection();
        $pending = $c->query("SELECT COUNT(*) as n FROM orders WHERE status='pending'")->fetch_assoc()['n'];
        $c->close();
    } catch(Exception $e) {}
    echo '
<div class="topbar">
  <div class="topbar-title">
    <h1>'.htmlspecialchars($title).'</h1>
    '.($subtitle ? '<p>'.htmlspecialchars($subtitle).'</p>' : '').'
  </div>
  <div class="topbar-right">
    <span style="font-size:12px;color:var(--text-m);">'.date('D, M d Y').'</span>
    <a href="'.SITE_URL.'/admin/orders.php?status=pending" class="topbar-btn" title="Pending Orders">
      <i class="fas fa-bell"></i>
      '.($pending > 0 ? '<span class="badge">'.$pending.'</span>' : '').'
    </a>
    <a href="'.SITE_URL.'/index.php" class="topbar-btn" title="View Site" target="_blank">
      <i class="fas fa-external-link-alt"></i>
    </a>
  </div>
</div>';
}

function adminFoot() {
    echo '
<div id="toast" style="position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px;"></div>
<script>
function toast(msg, type="success") {
    const t = document.createElement("div");
    t.style.cssText = "background:#fff;border:1px solid var(--border);border-radius:10px;padding:12px 18px;box-shadow:0 8px 24px rgba(0,0,0,.12);font-size:13.5px;font-weight:600;display:flex;align-items:center;gap:10px;max-width:320px;animation:slideIn .3s ease";
    const colors = {success:"#16a34a",error:"#ef4444",warning:"#f59e0b"};
    t.innerHTML = \'<i class="fas fa-\' + (type=="success"?"check-circle":type=="error"?"times-circle":"exclamation-circle") + \'" style="color:\' + colors[type] + \'"></i>\' + msg;
    document.getElementById("toast").appendChild(t);
    setTimeout(() => t.remove(), 3000);
}
// Table search
document.querySelectorAll("[data-search]").forEach(inp => {
    inp.addEventListener("input", () => {
        const q = inp.value.toLowerCase();
        const tbody = document.querySelector(inp.dataset.search);
        if(!tbody) return;
        tbody.querySelectorAll("tr").forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? "" : "none";
        });
    });
});
// Modal
function openModal(id){ document.getElementById(id).classList.add("open"); }
function closeModal(id){ document.getElementById(id).classList.remove("open"); }
document.querySelectorAll(".modal-overlay").forEach(m => {
    m.addEventListener("click", e => { if(e.target===m) m.classList.remove("open"); });
});
</script>
<style>@keyframes slideIn{from{transform:translateX(100%);opacity:0}to{transform:translateX(0);opacity:1}}</style>
</body></html>';
}
?>