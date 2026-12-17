<?php
require_once 'includes/db.php';
$id = (int)($_GET['id'] ?? 0);

$p = mysqli_fetch_assoc(mysqli_query($conn,"
  SELECT p.*, u.name AS seller_name, u.college, u.id AS uid,
    COALESCE(AVG(r.rating),0) AS avg_rating, COUNT(r.id) AS review_count
  FROM projects p JOIN users u ON p.seller_id=u.id
  LEFT JOIN reviews r ON r.project_id=p.id
  WHERE p.id=$id AND p.status='active' GROUP BY p.id"));

if(!$p) { header("Location: browse.php"); exit; }

// Check if purchased
$purchased = false;
if(isLoggedIn() && isBuyer()){
  $bid = (int)$_SESSION['user_id'];
  $purchased = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id FROM purchases WHERE buyer_id=$bid AND project_id=$id"))!=null;
}

// Check wishlist
$wished = false;
if(isLoggedIn() && isBuyer()){
  $bid=(int)$_SESSION['user_id'];
  $wished = mysqli_fetch_assoc(mysqli_query($conn,"SELECT id FROM wishlist WHERE buyer_id=$bid AND project_id=$id"))!=null;
}

// Handle wishlist toggle
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['wishlist'])){
  if(!isLoggedIn()) { flashSet('detail','Please login to save projects.','error'); redirect("login.php"); }
  $bid=(int)$_SESSION['user_id'];
  if($wished){ mysqli_query($conn,"DELETE FROM wishlist WHERE buyer_id=$bid AND project_id=$id"); flashSet('detail','Removed from wishlist.'); }
  else { mysqli_query($conn,"INSERT IGNORE INTO wishlist (buyer_id,project_id) VALUES ($bid,$id)"); flashSet('detail','❤️ Saved to wishlist!','success'); }
  redirect("project.php?id=$id");
}

// Handle purchase (demo: just record it)
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['buy'])){
  if(!isLoggedIn()) { flashSet('detail','Please login to purchase.','error'); redirect("login.php"); }
  if(!isBuyer()) { flashSet('detail','Sellers cannot purchase projects.','error'); redirect("project.php?id=$id"); }
  $bid=(int)$_SESSION['user_id'];
  if(!$purchased){
    $txn='TXN'.rand(100000,999999);
    $amt=(float)$p['price'];
    mysqli_query($conn,"INSERT INTO purchases (buyer_id,project_id,amount,txn_id) VALUES ($bid,$id,$amt,'$txn')");
    mysqli_query($conn,"UPDATE projects SET downloads=downloads+1 WHERE id=$id");
    flashSet('detail',"✅ Payment successful! TXN ID: $txn. You can now download the project.",'success');
    $purchased = true;
  }
  redirect("project.php?id=$id");
}

// Handle review
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['submit_review'])){
  if(!isLoggedIn()||!isBuyer()) { redirect("login.php"); }
  if(!$purchased) { flashSet('detail','Purchase the project to leave a review.','error'); redirect("project.php?id=$id"); }
  $bid=(int)$_SESSION['user_id'];
  $rating=(int)$_POST['rating'];
  $review=sanitize($conn,$_POST['review']??'');
  if($rating<1||$rating>5) { flashSet('detail','Invalid rating.','error'); redirect("project.php?id=$id"); }
  mysqli_query($conn,"INSERT INTO reviews (buyer_id,project_id,rating,review) VALUES ($bid,$id,$rating,'$review')
    ON DUPLICATE KEY UPDATE rating=$rating,review='$review'");
  flashSet('detail','⭐ Review submitted!','success');
  redirect("project.php?id=$id");
}

// Fetch reviews
$reviews = mysqli_query($conn,"
  SELECT r.*, u.name FROM reviews r JOIN users u ON r.buyer_id=u.id
  WHERE r.project_id=$id ORDER BY r.created_at DESC LIMIT 10");

$pageTitle = htmlspecialchars($p['title']);
$grads=['Web Development'=>'linear-gradient(135deg,#1e40af,#3b82f6)','AI/ML'=>'linear-gradient(135deg,#5b21b6,#8b5cf6)','Python'=>'linear-gradient(135deg,#065f46,#10b981)','Java'=>'linear-gradient(135deg,#92400e,#f59e0b)','DBMS'=>'linear-gradient(135deg,#9d174d,#ec4899)','Android'=>'linear-gradient(135deg,#166534,#22c55e)','Cloud'=>'linear-gradient(135deg,#0369a1,#0ea5e9)','Blockchain'=>'linear-gradient(135deg,#1e3a8a,#6366f1)'];
$grad=$grads[$p['category']]??'linear-gradient(135deg,#1e40af,#3b82f6)';
$icon=$p['preview_image']?:'📁';
$stars=round($p['avg_rating']);
$techArr=array_map('trim',explode(',',$p['tech_stack']));
$discount=$p['original_price']>$p['price']?round((1-$p['price']/$p['original_price'])*100):0;
require_once 'includes/header.php';
?>

<div class="container" style="padding:40px 24px 60px">
  <a href="browse.php" style="display:inline-flex;align-items:center;gap:6px;font-size:.84rem;color:var(--gray-500);margin-bottom:24px;text-decoration:none">← Back to Browse</a>
  <?= showFlash('detail') ?>
  <div style="display:grid;grid-template-columns:1.8fr 1fr;gap:32px;align-items:start">
    <!-- LEFT -->
    <div>
      <div style="background:<?=$grad?>;height:300px;border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:7rem;margin-bottom:22px"><?=$icon?></div>
      <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px">
        <span class="tag tag-blue"><?=htmlspecialchars($p['category'])?></span>
        <?php if($p['downloads']>200): ?><span style="background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;font-size:.7rem;font-weight:700;padding:3px 10px;border-radius:50px">🔥 Trending</span><?php endif; ?>
      </div>
      <h1 style="font-family:'Syne',sans-serif;font-size:1.7rem;font-weight:800;margin-bottom:12px;line-height:1.2"><?=htmlspecialchars($p['title'])?></h1>
      <div style="display:flex;flex-wrap:wrap;gap:16px;font-size:.84rem;color:var(--gray-500);margin-bottom:20px">
        <span>⭐ <?=number_format($p['avg_rating'],1)?> (<?=$p['review_count']?> reviews)</span>
        <span>📥 <?=$p['downloads']?> downloads</span>
        <span>👤 <?=htmlspecialchars($p['seller_name'])?> · <?=htmlspecialchars($p['college'])?></span>
        <span>📅 <?=date('M Y',strtotime($p['created_at']))?></span>
      </div>
      <p style="color:var(--gray-600);line-height:1.75;margin-bottom:20px"><?=nl2br(htmlspecialchars($p['description']))?></p>

      <?php if($p['youtube_link']): ?>
      <div style="margin-bottom:20px">
        <h3 style="font-family:'Syne',sans-serif;font-weight:700;font-size:.92rem;margin-bottom:10px">📹 Demo Video</h3>
        <a href="<?=htmlspecialchars($p['youtube_link'])?>" target="_blank" class="btn btn-outline btn-sm">▶ Watch on YouTube</a>
      </div>
      <?php endif; ?>

      <div style="margin-bottom:20px">
        <h3 style="font-family:'Syne',sans-serif;font-weight:700;font-size:.92rem;color:var(--gray-700);margin-bottom:10px">Tech Stack</h3>
        <div style="display:flex;gap:8px;flex-wrap:wrap"><?php foreach($techArr as $t): ?><span class="tag tag-blue"><?=htmlspecialchars($t)?></span><?php endforeach; ?></div>
      </div>

      <!-- REVIEWS -->
      <div>
        <h3 style="font-family:'Syne',sans-serif;font-weight:700;font-size:.95rem;margin-bottom:14px">Student Reviews</h3>
        <?php if(mysqli_num_rows($reviews)===0): ?>
          <p style="color:var(--gray-400);font-size:.85rem">No reviews yet. Be the first!</p>
        <?php else: while($rv=mysqli_fetch_assoc($reviews)): ?>
          <div style="background:var(--gray-50);border-radius:12px;padding:14px 16px;margin-bottom:10px">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px">
              <div style="width:32px;height:32px;border-radius:50%;background:var(--blue-500);display:grid;place-items:center;font-size:.75rem;color:#fff;font-weight:700"><?=strtoupper(substr($rv['name'],0,1))?></div>
              <div><strong style="font-size:.87rem"><?=htmlspecialchars($rv['name'])?></strong><br><span style="color:var(--accent);font-size:.85rem"><?=str_repeat('★',$rv['rating']).(5-$rv['rating']>0?str_repeat('☆',5-$rv['rating']):'')?></span></div>
            </div>
            <p style="font-size:.83rem;color:var(--gray-600);line-height:1.5"><?=htmlspecialchars($rv['review'])?></p>
          </div>
        <?php endwhile; endif; ?>

        <?php if($purchased): ?>
        <div style="background:#fff;border:1px solid var(--gray-200);border-radius:12px;padding:18px;margin-top:16px">
          <h4 style="font-family:'Syne',sans-serif;font-weight:700;font-size:.88rem;margin-bottom:12px">Leave Your Review</h4>
          <form method="POST">
            <div class="form-group">
              <label class="form-label">Rating</label>
              <select name="rating" class="form-input"><option value="5">★★★★★ Excellent</option><option value="4">★★★★ Good</option><option value="3">★★★ Average</option><option value="2">★★ Poor</option><option value="1">★ Terrible</option></select>
            </div>
            <div class="form-group">
              <label class="form-label">Review</label>
              <textarea name="review" class="form-input" placeholder="Share your experience with this project…"></textarea>
            </div>
            <button type="submit" name="submit_review" class="btn btn-primary btn-sm">Submit Review</button>
          </form>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- RIGHT: PURCHASE BOX -->
    <div style="position:sticky;top:84px">
      <div style="background:#fff;border-radius:20px;border:1px solid var(--gray-200);padding:26px;box-shadow:var(--shadow-md)">
        <div style="font-family:'Syne',sans-serif;font-size:2rem;font-weight:800;color:var(--blue-600)">₹<?=number_format($p['price'])?></div>
        <?php if($discount>0): ?>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:14px">
          <span style="font-size:.88rem;color:var(--gray-400);text-decoration:line-through">₹<?=number_format($p['original_price'])?></span>
          <span class="tag tag-green">Save <?=$discount?>%</span>
        </div>
        <?php endif; ?>
        <ul style="list-style:none;margin-bottom:18px">
          <?php foreach(['Instant download after payment','Full source code included','Complete documentation','Lifetime access','Invoice & receipt generated'] as $f): ?>
          <li style="display:flex;align-items:center;gap:8px;font-size:.83rem;color:var(--gray-600);padding:5px 0"><span style="color:var(--accent2);font-weight:700">✓</span><?=$f?></li>
          <?php endforeach; ?>
        </ul>

        <?php if($purchased): ?>
          <div style="background:#d1fae5;border:1px solid #6ee7b7;border-radius:10px;padding:12px 14px;text-align:center;margin-bottom:12px;font-size:.88rem;color:#065f46;font-weight:600">✅ You own this project</div>
          <a href="<?=htmlspecialchars($p['file_path']?:'#')?>" class="btn btn-primary" style="width:100%;justify-content:center">📥 Download Now</a>
        <?php elseif(isLoggedIn()&&isBuyer()): ?>
          <form method="POST">
            <button type="submit" name="buy" class="btn btn-accent" style="width:100%;justify-content:center;margin-bottom:10px">Buy Now – ₹<?=number_format($p['price'])?></button>
          </form>
          <form method="POST">
            <button type="submit" name="wishlist" class="btn btn-outline" style="width:100%;justify-content:center"><?=$wished?'❤️ Saved':'♡ Add to Wishlist'?></button>
          </form>
        <?php elseif(!isLoggedIn()): ?>
          <a href="login.php" class="btn btn-accent" style="width:100%;justify-content:center;margin-bottom:10px">Login to Purchase</a>
          <a href="register.php" class="btn btn-outline" style="width:100%;justify-content:center">Create Account</a>
        <?php else: ?>
          <div style="text-align:center;color:var(--gray-400);font-size:.85rem">Sellers cannot purchase projects.</div>
        <?php endif; ?>

        <div class="disclaimer" style="margin-top:14px"><strong style="display:block;margin-bottom:4px">⚠️ Academic Disclaimer</strong>For learning and reference only. Misuse for academic submission is discouraged.</div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
