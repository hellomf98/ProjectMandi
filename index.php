<?php
$pageTitle = 'Turn Your Projects Into Profit';
require_once 'includes/header.php';

// Fetch trending projects
$trending = mysqli_query($conn,"
  SELECT p.*, u.name AS seller_name, u.college,
    COALESCE(AVG(r.rating),0) AS avg_rating, COUNT(r.id) AS review_count
  FROM projects p
  JOIN users u ON p.seller_id=u.id
  LEFT JOIN reviews r ON r.project_id=p.id
  WHERE p.status='active'
  GROUP BY p.id
  ORDER BY p.downloads DESC LIMIT 6");

// Category counts
$cats = ['Web Development','Python','Java','AI/ML','DBMS','Android','Cloud','Blockchain'];
$catIcons = ['🌐','🐍','☕','🤖','🗄️','📱','☁️','⛓️'];
$catColors = ['#dbeafe','#d1fae5','#fef3c7','#ede9fe','#fce7f3','#dcfce7','#e0f2fe','#fef9c3'];
$catCounts = [];
foreach ($cats as $c) {
    $r = mysqli_query($conn,"SELECT COUNT(*) AS n FROM projects WHERE category='".mysqli_real_escape_string($conn,$c)."' AND status='active'");
    $catCounts[$c] = mysqli_fetch_assoc($r)['n'];
}

// Stats
$totalProjects = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM projects WHERE status='active'"))['n'];
$totalUsers    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM users"))['n'];
$totalEarnings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(amount),0) AS n FROM purchases"))['n'];
?>

<!-- HERO -->
<div style="background:linear-gradient(135deg,#0a1628 0%,#1a3a6e 55%,#1e40af 100%);min-height:88vh;display:flex;align-items:center;position:relative;overflow:hidden;padding-top:0;margin-top:-68px;padding-top:68px">
  <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px);background-size:48px 48px;pointer-events:none"></div>
  <div class="container" style="position:relative;z-index:2;padding:80px 24px 60px">
    <div style="max-width:660px">
      <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:50px;padding:6px 16px;margin-bottom:28px">
        <span style="width:7px;height:7px;background:var(--accent);border-radius:50%;display:block;animation:pulse 2s infinite"></span>
        <span style="font-size:.82rem;color:rgba(255,255,255,.9);font-weight:500">🎓 India's #1 Student Project Marketplace</span>
      </div>
      <h1 style="font-family:'Syne',sans-serif;font-size:clamp(2.2rem,5vw,3.8rem);font-weight:800;color:#fff;line-height:1.1;margin-bottom:16px">
        Turn your projects into <span style="background:linear-gradient(135deg,#fbbf24,#f59e0b);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text">profit.</span>
      </h1>
      <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:32px">
        <p style="color:rgba(255,255,255,.75);font-size:1.05rem;display:flex;align-items:center;gap:10px"><span style="color:var(--accent);font-weight:700">→</span> Sell. Learn. Earn.</p>
        <p style="color:rgba(255,255,255,.75);font-size:1.05rem;display:flex;align-items:center;gap:10px"><span style="color:var(--accent);font-weight:700">→</span> Why let your project sit unused? Sell it and earn.</p>
      </div>
      <!-- Search -->
      <form action="browse.php" method="GET" style="display:flex;gap:0;background:rgba(255,255,255,.1);border:1.5px solid rgba(255,255,255,.2);border-radius:60px;padding:5px 5px 5px 20px;margin-bottom:32px;max-width:520px">
        <input name="q" placeholder="Search projects: React, ML, Java, DBMS…" value="<?=htmlspecialchars($_GET['q']??'')?>" style="flex:1;background:transparent;border:none;outline:none;color:#fff;font-size:.92rem;font-family:'DM Sans',sans-serif">
        <button type="submit" style="background:var(--blue-400);border:none;padding:10px 22px;border-radius:50px;color:#fff;font-weight:600;font-size:.88rem;cursor:pointer">🔍 Search</button>
      </form>
      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:48px">
        <a href="browse.php" class="btn btn-accent">Browse Projects →</a>
        <a href="register.php?role=seller" class="btn" style="background:rgba(255,255,255,.12);color:#fff;border:1.5px solid rgba(255,255,255,.25)">Start Selling</a>
      </div>
      <div style="display:flex;gap:36px;flex-wrap:wrap">
        <div><div style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;color:#fff"><?=$totalProjects?>+</div><div style="font-size:.8rem;color:rgba(255,255,255,.6)">Projects Uploaded</div></div>
        <div><div style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;color:#fff"><?=$totalUsers?>+</div><div style="font-size:.8rem;color:rgba(255,255,255,.6)">Students Enrolled</div></div>
        <div><div style="font-family:'Syne',sans-serif;font-size:1.8rem;font-weight:800;color:#fff">₹<?=number_format($totalEarnings)?>+</div><div style="font-size:.8rem;color:rgba(255,255,255,.6)">Total Earnings</div></div>
      </div>
    </div>
  </div>
</div>

<!-- CATEGORIES -->
<section style="padding:72px 0;background:var(--gray-50)">
  <div class="container">
    <div style="font-family:'Syne',sans-serif;font-size:.76rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--blue-500);margin-bottom:10px">Explore by Domain</div>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:32px;flex-wrap:wrap;gap:12px">
      <h2 style="font-family:'Syne',sans-serif;font-size:1.9rem;font-weight:800">Browse <span style="color:var(--blue-500)">Categories</span></h2>
      <a href="browse.php" class="btn btn-outline btn-sm">View All →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:14px">
      <?php foreach($cats as $i=>$cat): ?>
      <a href="browse.php?cat=<?=urlencode($cat)?>" style="background:#fff;border-radius:var(--radius);padding:22px 14px;text-align:center;border:2px solid transparent;transition:.22s;box-shadow:var(--shadow-sm);display:block;cursor:pointer;text-decoration:none" onmouseover="this.style.borderColor='#3b82f6';this.style.transform='translateY(-3px)'" onmouseout="this.style.borderColor='transparent';this.style.transform=''">
        <div style="width:50px;height:50px;border-radius:13px;background:<?=$catColors[$i]?>;display:grid;place-items:center;font-size:1.4rem;margin:0 auto 10px"><?=$catIcons[$i]?></div>
        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:.85rem;color:var(--gray-900);margin-bottom:3px"><?=$cat?></div>
        <div style="font-size:.73rem;color:var(--gray-400)"><?=$catCounts[$cat]?> projects</div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TRENDING PROJECTS -->
<section style="padding:72px 0">
  <div class="container">
    <div style="font-family:'Syne',sans-serif;font-size:.76rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--blue-500);margin-bottom:10px">Handpicked for You</div>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;margin-bottom:32px;flex-wrap:wrap;gap:12px">
      <h2 style="font-family:'Syne',sans-serif;font-size:1.9rem;font-weight:800">Featured & <span style="color:var(--blue-500)">Trending</span></h2>
      <a href="browse.php" class="btn btn-outline btn-sm">View All →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:22px">
      <?php while($p=mysqli_fetch_assoc($trending)): ?>
        <?php
          $techArr = array_map('trim',explode(',',$p['tech_stack']));
          $icon = $p['preview_image'] ?: '📁';
          $cats2 = ['Web Development'=>'linear-gradient(135deg,#1e40af,#3b82f6)','AI/ML'=>'linear-gradient(135deg,#5b21b6,#8b5cf6)','Python'=>'linear-gradient(135deg,#065f46,#10b981)','Java'=>'linear-gradient(135deg,#92400e,#f59e0b)','DBMS'=>'linear-gradient(135deg,#9d174d,#ec4899)','Android'=>'linear-gradient(135deg,#166534,#22c55e)','Cloud'=>'linear-gradient(135deg,#0369a1,#0ea5e9)','Blockchain'=>'linear-gradient(135deg,#1e3a8a,#6366f1)'];
          $grad = $cats2[$p['category']] ?? 'linear-gradient(135deg,#1e40af,#3b82f6)';
          $stars = round($p['avg_rating']);
        ?>
        <a href="project.php?id=<?=$p['id']?>" style="text-decoration:none;color:inherit">
          <div class="card" style="cursor:pointer">
            <div class="card-img" style="background:<?=$grad?>"><?=$icon?></div>
            <div class="card-body">
              <div class="card-cat"><?=htmlspecialchars($p['category'])?></div>
              <div class="card-title"><?=htmlspecialchars($p['title'])?></div>
              <div class="card-desc"><?=htmlspecialchars($p['description'])?></div>
              <div class="card-tech"><?php foreach(array_slice($techArr,0,3) as $t): ?><span class="tech-pill"><?=htmlspecialchars($t)?></span><?php endforeach; ?></div>
              <div class="card-footer">
                <div style="font-size:.78rem;color:var(--gray-400)"><?=htmlspecialchars($p['seller_name'])?></div>
                <div class="card-price">₹<?=number_format($p['price'])?></div>
              </div>
              <div class="card-rating" style="margin-top:8px">
                <span><?=str_repeat('★',$stars).str_repeat('☆',5-$stars)?></span>
                <?=number_format($p['avg_rating'],1)?> (<?=$p['review_count']?> reviews) · <?=$p['downloads']?> downloads
              </div>
            </div>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section style="padding:72px 0;background:var(--gray-50)">
  <div class="container">
    <div style="font-family:'Syne',sans-serif;font-size:.76rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--blue-500);margin-bottom:10px">Simple Process</div>
    <h2 style="font-family:'Syne',sans-serif;font-size:1.9rem;font-weight:800;margin-bottom:40px">How <span style="color:var(--blue-500)">ProjectMandi</span> Works</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px">
      <?php $steps=[['📝','Create Account','Sign up as Buyer or Seller in 60 seconds.'],['📤','Upload Project','Add details, tech stack, price and files.'],['💳','Secure Payment','Buyers pay via Razorpay — funds held securely.'],['📥','Download & Learn','Instant access after purchase with receipt.']];
      foreach($steps as $i=>$s): ?>
      <div style="background:#fff;border-radius:var(--radius);padding:28px 22px;border:1px solid var(--gray-100);position:relative;transition:.2s" onmouseover="this.style.boxShadow='var(--shadow-md)'" onmouseout="this.style.boxShadow=''">
        <div style="font-family:'Syne',sans-serif;font-size:2.5rem;font-weight:800;color:var(--blue-100);position:absolute;top:14px;right:18px;line-height:1">0<?=$i+1?></div>
        <div style="font-size:1.4rem;margin-bottom:12px"><?=$s[0]?></div>
        <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:.95rem;margin-bottom:8px"><?=$s[1]?></div>
        <div style="font-size:.83rem;color:var(--gray-500);line-height:1.6"><?=$s[2]?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<style>@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.6;transform:scale(.8)}}</style>
<?php require_once 'includes/footer.php'; ?>
