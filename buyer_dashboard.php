<?php
$pageTitle = 'My Library';
require_once 'includes/db.php';
if(!isLoggedIn()||!isBuyer()) { redirect('login.php'); }
$uid=(int)$_SESSION['user_id'];

$purchased = mysqli_query($conn,"
  SELECT pu.*, p.title, p.category, p.tech_stack, p.preview_image, p.file_path, p.seller_id, u.name AS seller_name
  FROM purchases pu JOIN projects p ON pu.project_id=p.id JOIN users u ON p.seller_id=u.id
  WHERE pu.buyer_id=$uid ORDER BY pu.created_at DESC");

$wishlist  = mysqli_query($conn,"
  SELECT w.*, p.id AS pid, p.title, p.category, p.price, p.preview_image, u.name AS seller_name
  FROM wishlist w JOIN projects p ON w.project_id=p.id JOIN users u ON p.seller_id=u.id
  WHERE w.buyer_id=$uid ORDER BY w.created_at DESC");

$totalSpent  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) AS n FROM purchases WHERE buyer_id=$uid"))['n'];
$totalBought = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM purchases WHERE buyer_id=$uid"))['n'];
$wishCount   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM wishlist WHERE buyer_id=$uid"))['n'];
$reviewCount = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM reviews WHERE buyer_id=$uid"))['n'];

// Remove from wishlist
if(isset($_GET['unwish'])){
  $pid=(int)$_GET['unwish'];
  mysqli_query($conn,"DELETE FROM wishlist WHERE buyer_id=$uid AND project_id=$pid");
  redirect('buyer_dashboard.php');
}

require_once 'includes/header.php';
?>

<div class="container" style="padding:40px 24px 60px">
  <?= showFlash('buyer') ?>
  <div style="background:linear-gradient(135deg,#0f2044,#1e4db7);border-radius:20px;padding:30px 32px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
    <div>
      <h2 style="font-family:'Syne',sans-serif;font-size:1.5rem;font-weight:800;color:#fff;margin-bottom:4px">👋 Welcome, <?=htmlspecialchars($_SESSION['name'])?>!</h2>
      <p style="color:rgba(255,255,255,.7);font-size:.88rem">Your learning library and wishlist</p>
    </div>
    <a href="browse.php" class="btn" style="background:rgba(255,255,255,.15);color:#fff;border:1.5px solid rgba(255,255,255,.3)">Browse More →</a>
  </div>

  <!-- KPIs -->
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:16px;margin-bottom:28px">
    <?php foreach([['📚',$totalBought,'Purchased','#dbeafe'],['♡',$wishCount,'Wishlist','#fef3c7'],['⭐',$reviewCount,'Reviews Given','#d1fae5'],['💳','₹'.number_format($totalSpent),'Total Spent','#ede9fe']] as $k): ?>
    <div style="background:#fff;border-radius:var(--radius);padding:18px;border:1px solid var(--gray-100);display:flex;align-items:center;gap:12px">
      <div style="width:42px;height:42px;border-radius:12px;background:<?=$k[3]?>;display:grid;place-items:center;font-size:1.2rem;flex-shrink:0"><?=$k[0]?></div>
      <div><div style="font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800"><?=$k[1]?></div><div style="font-size:.73rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:.05em"><?=$k[2]?></div></div>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
    <!-- MY LIBRARY -->
    <div style="background:#fff;border-radius:var(--radius);border:1px solid var(--gray-100);overflow:hidden">
      <div style="padding:16px 20px;border-bottom:1px solid var(--gray-100);font-family:'Syne',sans-serif;font-weight:700">📚 My Library</div>
      <div style="padding:16px 20px">
        <?php if(mysqli_num_rows($purchased)===0): ?>
          <div style="text-align:center;padding:28px 0">
            <div style="font-size:2.5rem;margin-bottom:10px">📂</div>
            <p style="color:var(--gray-400);font-size:.88rem">No purchases yet. <a href="browse.php" style="color:var(--blue-500)">Browse projects</a></p>
          </div>
        <?php else: while($p=mysqli_fetch_assoc($purchased)): ?>
        <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--gray-50)">
          <div style="font-size:1.5rem;flex-shrink:0"><?=$p['preview_image']?:'📁'?></div>
          <div style="flex:1;min-width:0">
            <a href="project.php?id=<?=$p['project_id']?>" style="font-weight:600;font-size:.85rem;color:var(--gray-900);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block"><?=htmlspecialchars($p['title'])?></a>
            <div style="font-size:.72rem;color:var(--gray-400)"><?=htmlspecialchars($p['category'])?> · ₹<?=number_format($p['amount'])?></div>
            <div style="font-size:.7rem;color:var(--gray-300)">TXN: <?=htmlspecialchars($p['txn_id'])?></div>
          </div>
          <a href="<?=htmlspecialchars($p['file_path']?:'#')?>" class="btn btn-outline btn-sm">↓</a>
        </div>
        <?php endwhile; endif; ?>
      </div>
    </div>

    <!-- WISHLIST -->
    <div style="background:#fff;border-radius:var(--radius);border:1px solid var(--gray-100);overflow:hidden">
      <div style="padding:16px 20px;border-bottom:1px solid var(--gray-100);font-family:'Syne',sans-serif;font-weight:700">❤️ Wishlist</div>
      <div style="padding:16px 20px">
        <?php if(mysqli_num_rows($wishlist)===0): ?>
          <div style="text-align:center;padding:28px 0">
            <div style="font-size:2.5rem;margin-bottom:10px">♡</div>
            <p style="color:var(--gray-400);font-size:.88rem">Nothing saved yet.</p>
          </div>
        <?php else: while($w=mysqli_fetch_assoc($wishlist)): ?>
        <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--gray-50)">
          <div style="font-size:1.5rem;flex-shrink:0"><?=$w['preview_image']?:'📁'?></div>
          <div style="flex:1;min-width:0">
            <a href="project.php?id=<?=$w['pid']?>" style="font-weight:600;font-size:.85rem;color:var(--gray-900);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block"><?=htmlspecialchars($w['title'])?></a>
            <div style="font-size:.72rem;color:var(--gray-400)"><?=htmlspecialchars($w['seller_name'])?> · ₹<?=number_format($w['price'])?></div>
          </div>
          <div style="display:flex;gap:6px;flex-shrink:0">
            <a href="project.php?id=<?=$w['pid']?>" class="btn btn-accent btn-sm">Buy</a>
            <a href="?unwish=<?=$w['pid']?>" class="btn btn-sm" style="background:var(--gray-100);color:var(--gray-500)">✕</a>
          </div>
        </div>
        <?php endwhile; endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
