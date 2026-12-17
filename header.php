<?php
require_once __DIR__ . '/db.php';
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>ProjectMandi – <?= ucfirst($pageTitle ?? 'Marketplace') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
:root{
  --blue-900:#0a1628;--blue-800:#0f2044;--blue-700:#1a3a6e;
  --blue-600:#1e4db7;--blue-500:#2563eb;--blue-400:#3b82f6;
  --blue-100:#dbeafe;--blue-50:#eff6ff;
  --accent:#f59e0b;--accent2:#10b981;
  --white:#fff;--gray-50:#f8fafc;--gray-100:#f1f5f9;
  --gray-200:#e2e8f0;--gray-400:#94a3b8;--gray-500:#64748b;
  --gray-700:#334155;--gray-900:#0f172a;
  --radius:14px;
  --shadow-sm:0 2px 8px rgba(37,99,235,.08);
  --shadow-md:0 8px 32px rgba(37,99,235,.12);
  --shadow-lg:0 20px 60px rgba(37,99,235,.18);
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:'DM Sans',sans-serif;background:var(--white);color:var(--gray-900);padding-top:68px}
a{text-decoration:none;color:inherit}
img{max-width:100%}
.container{max-width:1160px;margin:0 auto;padding:0 24px}
.btn{display:inline-flex;align-items:center;gap:8px;padding:10px 22px;border-radius:50px;font-family:'Syne',sans-serif;font-weight:600;font-size:.88rem;cursor:pointer;border:none;transition:.2s;text-decoration:none}
.btn-primary{background:var(--blue-500);color:#fff;box-shadow:0 4px 14px rgba(37,99,235,.3)}
.btn-primary:hover{background:var(--blue-600);transform:translateY(-1px)}
.btn-accent{background:var(--accent);color:#fff;box-shadow:0 4px 14px rgba(245,158,11,.3)}
.btn-accent:hover{background:#d97706;transform:translateY(-1px)}
.btn-outline{background:transparent;color:var(--blue-500);border:2px solid var(--blue-400)}
.btn-outline:hover{background:var(--blue-50)}
.btn-danger{background:#ef4444;color:#fff}
.btn-danger:hover{background:#dc2626}
.btn-sm{padding:7px 16px;font-size:.78rem}
.tag{display:inline-block;padding:3px 12px;border-radius:50px;font-size:.72rem;font-weight:600}
.tag-blue{background:var(--blue-100);color:var(--blue-600)}
.tag-green{background:#d1fae5;color:#065f46}
.tag-amber{background:#fef3c7;color:#92400e}

/* NAV */
nav{position:fixed;top:0;left:0;right:0;z-index:900;background:var(--blue-900);backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.07)}
.nav-inner{display:flex;align-items:center;justify-content:space-between;height:68px}
.logo{font-family:'Syne',sans-serif;font-size:1.45rem;font-weight:800;color:#fff;display:flex;align-items:center;gap:9px}
.logo-box{width:32px;height:32px;background:var(--blue-500);border-radius:9px;display:grid;place-items:center;font-size:.85rem}
.nav-links{display:flex;align-items:center;gap:24px;list-style:none}
.nav-links a{font-size:.88rem;font-weight:500;color:rgba(255,255,255,.75);transition:color .2s}
.nav-links a:hover,.nav-links a.active{color:#fff}
.nav-links a.active{font-weight:700}
.nav-right{display:flex;align-items:center;gap:10px}
.user-chip{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);border-radius:50px;padding:5px 14px 5px 5px;color:#fff;font-size:.83rem}
.user-chip .av{width:28px;height:28px;border-radius:50%;background:var(--blue-500);display:grid;place-items:center;font-size:.75rem;font-weight:700;flex-shrink:0}

/* FLASH */
.flash-wrap{padding:12px 24px 0;max-width:1160px;margin:0 auto}

/* CARD */
.card{background:#fff;border-radius:var(--radius);border:1px solid var(--gray-100);overflow:hidden;transition:.22s}
.card:hover{box-shadow:var(--shadow-md);transform:translateY(-3px)}
.card-img{height:150px;display:flex;align-items:center;justify-content:center;font-size:3.2rem}
.card-body{padding:16px}
.card-cat{font-size:.7rem;font-weight:700;color:var(--blue-500);text-transform:uppercase;letter-spacing:.06em;margin-bottom:6px}
.card-title{font-family:'Syne',sans-serif;font-weight:700;font-size:.95rem;margin-bottom:5px;line-height:1.3}
.card-desc{font-size:.8rem;color:var(--gray-500);line-height:1.5;margin-bottom:10px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.card-tech{display:flex;flex-wrap:wrap;gap:4px;margin-bottom:10px}
.tech-pill{background:var(--blue-50);color:var(--blue-600);font-size:.67rem;font-weight:600;padding:2px 8px;border-radius:50px}
.card-footer{display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--gray-100);padding-top:10px}
.card-price{font-family:'Syne',sans-serif;font-weight:800;font-size:1.05rem;color:var(--blue-600)}
.card-rating{font-size:.76rem;color:var(--gray-500)}
.card-rating span{color:var(--accent)}

/* FORM */
.form-group{margin-bottom:16px}
.form-label{display:block;font-size:.83rem;font-weight:600;color:var(--gray-700);margin-bottom:6px}
.form-input{width:100%;padding:10px 14px;border:1.5px solid var(--gray-200);border-radius:10px;font-size:.9rem;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s;color:var(--gray-900)}
.form-input:focus{border-color:var(--blue-400);box-shadow:0 0 0 3px rgba(37,99,235,.08)}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
textarea.form-input{resize:vertical;min-height:90px}
select.form-input{cursor:pointer}

/* PAGE HEADER */
.page-header{background:linear-gradient(135deg,var(--blue-900),var(--blue-700));padding:40px 0 36px;margin-bottom:32px}
.page-header h1{font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;color:#fff;margin-bottom:6px}
.page-header p{color:rgba(255,255,255,.7);font-size:.9rem}

/* DISCLAIMER */
.disclaimer{background:#fef3c7;border:1px solid #fde68a;border-radius:10px;padding:11px 14px;font-size:.78rem;color:#92400e;line-height:1.5}

/* PAGINATION */
.pagination{display:flex;gap:6px;justify-content:center;margin-top:32px;flex-wrap:wrap}
.pagination a,.pagination span{padding:7px 14px;border-radius:8px;font-size:.85rem;font-weight:600;border:1.5px solid var(--gray-200);color:var(--gray-700);background:#fff;transition:.2s}
.pagination a:hover{background:var(--blue-50);border-color:var(--blue-300)}
.pagination .current{background:var(--blue-500);color:#fff;border-color:var(--blue-500)}

@media(max-width:768px){
  .nav-links{display:none}
  .form-row{grid-template-columns:1fr}
}
</style>
</head>
<body>
<nav>
  <div class="container nav-inner">
    <a href="index.php" class="logo"><div class="logo-box">📦</div> ProjectMandi</a>
    <ul class="nav-links">
      <li><a href="index.php" <?=$currentPage==='index'?'class="active"':''?>>Home</a></li>
      <li><a href="browse.php" <?=$currentPage==='browse'?'class="active"':''?>>Browse</a></li>
      <?php if(isSeller()): ?>
        <li><a href="seller_dashboard.php" <?=$currentPage==='seller_dashboard'?'class="active"':''?>>Dashboard</a></li>
        <li><a href="upload.php" <?=$currentPage==='upload'?'class="active"':''?>>Upload Project</a></li>
      <?php elseif(isBuyer()): ?>
        <li><a href="buyer_dashboard.php" <?=$currentPage==='buyer_dashboard'?'class="active"':''?>>My Library</a></li>
      <?php endif; ?>
    </ul>
    <div class="nav-right">
      <?php if(isLoggedIn()): ?>
        <div class="user-chip">
          <div class="av"><?= strtoupper(substr($_SESSION['name'],0,1)) ?></div>
          <?= htmlspecialchars($_SESSION['name']) ?>
        </div>
        <a href="logout.php" class="btn btn-outline" style="color:rgba(255,255,255,.8);border-color:rgba(255,255,255,.25);background:rgba(255,255,255,.08);padding:7px 16px;font-size:.8rem">Logout</a>
      <?php else: ?>
        <a href="login.php" class="btn" style="color:rgba(255,255,255,.85);background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2)">Login</a>
        <a href="register.php" class="btn btn-accent">Get Started</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
