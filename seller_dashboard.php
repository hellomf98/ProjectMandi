<?php
$pageTitle = 'Seller Dashboard';
require_once 'includes/db.php';
if(!isLoggedIn()||!isSeller()) { flashSet('login','Please login as a seller.','error'); redirect('login.php?role=seller'); }
$uid=(int)$_SESSION['user_id'];

// Stats
$totalEarnings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(pu.amount),0) AS n FROM purchases pu JOIN projects p ON pu.project_id=p.id WHERE p.seller_id=$uid"))['n'];
$totalDownloads = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(downloads),0) AS n FROM projects WHERE seller_id=$uid"))['n'];
$totalProjects  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM projects WHERE seller_id=$uid"))['n'];
$avgRating      = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(AVG(r.rating),0) AS n FROM reviews r JOIN projects p ON r.project_id=p.id WHERE p.seller_id=$uid"))['n'];

// Projects
$myProjects = mysqli_query($conn,"
  SELECT p.*, COALESCE(AVG(r.rating),0) AS avg_rating, COUNT(r.id) AS review_count
  FROM projects p LEFT JOIN reviews r ON r.project_id=p.id
  WHERE p.seller_id=$uid GROUP BY p.id ORDER BY p.created_at DESC");

// Recent sales
$recentSales = mysqli_query($conn,"
  SELECT pu.*, u.name AS buyer_name, p.title FROM purchases pu
  JOIN users u ON pu.buyer_id=u.id
  JOIN projects p ON pu.project_id=p.id
  WHERE p.seller_id=$uid ORDER BY pu.created_at DESC LIMIT 8");

require_once 'includes/header.php';
?>

<div class="container" style="padding:40px 24px 60px">
  <?= showFlash('dash') ?>
  <!-- Header -->
  <div style="background:linear-gradient(135deg,#0f2044,#1e4db7);border-radius:20px;padding:30px 32px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
    <div>
      <h2 style="font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;color:#fff;margin-bottom:4px">👋 Welcome, <?=htmlspecialchars($_SESSION['name'])?>!</h2>
      <p style="color:rgba(255,255,255,.7);font-size:.88rem">Seller Dashboard – manage your projects and earnings</p>
    </div>
    <a href="upload.php" class="btn btn-accent">+ Upload Project</a>
  </div>

  <!-- KPIs -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:28px">
    <?php $kpis=[['💰','₹'.number_format($totalEarnings),'Total Earnings','#dbeafe'],['📥',$totalDownloads,'Total Downloads','#d1fae5'],['📦',$totalProjects,'Active Listings','#fef3c7'],['⭐',number_format($avgRating,1),'Avg Rating','#ede9fe']]; ?>
    <?php foreach($kpis as $k): ?>
    <div style="background:#fff;border-radius:var(--radius);padding:18px;border:1px solid var(--gray-100);display:flex;align-items:center;gap:12px">
      <div style="width:42px;height:42px;border-radius:12px;background:<?=$k[3]?>;display:grid;place-items:center;font-size:1.2rem;flex-shrink:0"><?=$k[0]?></div>
      <div><div style="font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800"><?=$k[1]?></div><div style="font-size:.73rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:.05em"><?=$k[2]?></div></div>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:24px">
    <!-- MY PROJECTS -->
    <div style="background:#fff;border-radius:var(--radius);border:1px solid var(--gray-100);overflow:hidden">
      <div style="padding:16px 20px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;justify-content:space-between">
        <span style="font-family:'Syne',sans-serif;font-weight:700">My Projects</span>
        <a href="upload.php" class="btn btn-primary btn-sm">+ New</a>
      </div>
      <div style="padding:16px 20px">
        <?php if(mysqli_num_rows($myProjects)===0): ?>
          <p style="color:var(--gray-400);text-align:center;padding:24px 0;font-size:.88rem">No projects yet. <a href="upload.php" style="color:var(--blue-500)">Upload your first project!</a></p>
        <?php else: while($p=mysqli_fetch_assoc($myProjects)): ?>
        <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--gray-50)">
          <div style="font-size:1.5rem"><?=$p['preview_image']?:'📁'?></div>
          <div style="flex:1;min-width:0">
            <a href="project.php?id=<?=$p['id']?>" style="font-weight:600;font-size:.86rem;color:var(--gray-900);display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=htmlspecialchars($p['title'])?></a>
            <div style="font-size:.73rem;color:var(--gray-400)"><?=$p['downloads']?> downloads · <?=number_format($p['avg_rating'],1)?>★ · <?=htmlspecialchars($p['category'])?></div>
          </div>
          <div style="text-align:right;flex-shrink:0">
            <div style="font-family:'Syne',sans-serif;font-weight:700;color:var(--blue-600);font-size:.9rem">₹<?=number_format($p['price'])?></div>
            <div style="font-size:.7rem;color:var(--gray-400)"><?=$p['status']?></div>
          </div>
          <a href="upload.php?edit=<?=$p['id']?>" style="font-size:.75rem;color:var(--blue-500)">Edit</a>
        </div>
        <?php endwhile; endif; ?>
      </div>
    </div>

    <!-- RECENT SALES -->
    <div style="background:#fff;border-radius:var(--radius);border:1px solid var(--gray-100);overflow:hidden">
      <div style="padding:16px 20px;border-bottom:1px solid var(--gray-100);font-family:'Syne',sans-serif;font-weight:700">Recent Sales</div>
      <div style="padding:16px 20px">
        <?php if(mysqli_num_rows($recentSales)===0): ?>
          <p style="color:var(--gray-400);text-align:center;padding:20px 0;font-size:.85rem">No sales yet.</p>
        <?php else: while($s=mysqli_fetch_assoc($recentSales)): ?>
        <div style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--gray-50)">
          <div style="width:34px;height:34px;border-radius:50%;background:var(--blue-500);display:grid;place-items:center;font-size:.75rem;color:#fff;font-weight:700;flex-shrink:0"><?=strtoupper(substr($s['buyer_name'],0,1))?></div>
          <div style="flex:1;min-width:0">
            <div style="font-weight:600;font-size:.84rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=htmlspecialchars($s['buyer_name'])?></div>
            <div style="font-size:.72rem;color:var(--gray-400);white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?=htmlspecialchars($s['title'])?></div>
          </div>
          <div style="font-family:'Syne',sans-serif;font-weight:700;color:var(--accent2);flex-shrink:0">+₹<?=number_format($s['amount'])?></div>
        </div>
        <?php endwhile; endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
