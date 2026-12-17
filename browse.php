<?php
$pageTitle = 'Browse Projects';
require_once 'includes/header.php';

$search = sanitize($conn, $_GET['q'] ?? '');
$cat    = sanitize($conn, $_GET['cat'] ?? '');
$sort   = sanitize($conn, $_GET['sort'] ?? 'downloads');
$page   = max(1,(int)($_GET['page']??1));
$perPage= 9;
$offset = ($page-1)*$perPage;

$where = "WHERE p.status='active'";
if ($search) $where .= " AND (p.title LIKE '%$search%' OR p.description LIKE '%$search%' OR p.tech_stack LIKE '%$search%')";
if ($cat)    $where .= " AND p.category='$cat'";

$orderBy = match($sort){
  'price_asc'  => 'p.price ASC',
  'price_desc' => 'p.price DESC',
  'newest'     => 'p.created_at DESC',
  'rating'     => 'avg_rating DESC',
  default      => 'p.downloads DESC',
};

$totalRes = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM projects p $where"))['n'];
$totalPages = ceil($totalRes/$perPage);

$result = mysqli_query($conn,"
  SELECT p.*, u.name AS seller_name, u.college,
    COALESCE(AVG(r.rating),0) AS avg_rating, COUNT(r.id) AS review_count
  FROM projects p
  JOIN users u ON p.seller_id=u.id
  LEFT JOIN reviews r ON r.project_id=p.id
  $where
  GROUP BY p.id
  ORDER BY $orderBy
  LIMIT $perPage OFFSET $offset");

$cats = ['','Web Development','Python','Java','AI/ML','DBMS','Android','Cloud','Blockchain'];
$grads = ['Web Development'=>'linear-gradient(135deg,#1e40af,#3b82f6)','AI/ML'=>'linear-gradient(135deg,#5b21b6,#8b5cf6)','Python'=>'linear-gradient(135deg,#065f46,#10b981)','Java'=>'linear-gradient(135deg,#92400e,#f59e0b)','DBMS'=>'linear-gradient(135deg,#9d174d,#ec4899)','Android'=>'linear-gradient(135deg,#166534,#22c55e)','Cloud'=>'linear-gradient(135deg,#0369a1,#0ea5e9)','Blockchain'=>'linear-gradient(135deg,#1e3a8a,#6366f1)'];
?>

<div class="page-header">
  <div class="container">
    <h1>Browse Projects</h1>
    <p>Discover <?=$totalRes?> real student projects across all domains</p>
    <form method="GET" style="display:flex;gap:0;background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.25);border-radius:50px;padding:5px 5px 5px 18px;max-width:500px;margin-top:18px">
      <input name="q" value="<?=htmlspecialchars($search)?>" placeholder="Search by title, tech, or topic…" style="flex:1;background:transparent;border:none;outline:none;color:#fff;font-size:.9rem;font-family:'DM Sans',sans-serif">
      <?php if($cat): ?><input type="hidden" name="cat" value="<?=htmlspecialchars($cat)?>"><?php endif; ?>
      <button type="submit" style="background:#fff;border:none;padding:9px 20px;border-radius:50px;color:var(--blue-600);font-weight:700;font-size:.85rem;cursor:pointer">Search</button>
    </form>
  </div>
</div>

<div class="container" style="padding-bottom:60px">
  <div style="display:grid;grid-template-columns:210px 1fr;gap:28px;align-items:start">
    <!-- SIDEBAR -->
    <div style="position:sticky;top:84px">
      <div style="background:#fff;border-radius:var(--radius);border:1px solid var(--gray-100);overflow:hidden;margin-bottom:14px">
        <div style="padding:13px 16px;border-bottom:1px solid var(--gray-100);font-family:'Syne',sans-serif;font-weight:700;font-size:.86rem;color:var(--gray-700)">Category</div>
        <div style="padding:12px 16px">
          <?php foreach($cats as $c): ?>
          <a href="browse.php?<?=http_build_query(array_merge($_GET,['cat'=>$c,'page'=>1]))?>" style="display:flex;align-items:center;justify-content:space-between;padding:6px 0;font-size:.83rem;color:<?=$cat===$c?'var(--blue-500)':'var(--gray-600)'?>;font-weight:<?=$cat===$c?'700':'400'?>;border-radius:6px;text-decoration:none">
            <span><?=$c?:'All Categories'?></span>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <div style="background:#fff;border-radius:var(--radius);border:1px solid var(--gray-100);overflow:hidden">
        <div style="padding:13px 16px;border-bottom:1px solid var(--gray-100);font-family:'Syne',sans-serif;font-weight:700;font-size:.86rem;color:var(--gray-700)">Sort By</div>
        <div style="padding:12px 16px;display:flex;flex-direction:column;gap:4px">
          <?php $sorts=['downloads'=>'Most Downloaded','newest'=>'Newest First','price_asc'=>'Price: Low→High','price_desc'=>'Price: High→Low','rating'=>'Top Rated']; ?>
          <?php foreach($sorts as $k=>$v): ?>
          <a href="browse.php?<?=http_build_query(array_merge($_GET,['sort'=>$k,'page'=>1]))?>" style="padding:6px 0;font-size:.83rem;color:<?=$sort===$k?'var(--blue-500)':'var(--gray-600)'?>;font-weight:<?=$sort===$k?'700':'400'?>;text-decoration:none"><?=$v?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- GRID -->
    <div>
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:8px">
        <span style="font-size:.88rem;color:var(--gray-500)"><?=$totalRes?> project<?=$totalRes!=1?'s':''?> found</span>
        <?php if($search||$cat): ?>
          <a href="browse.php" style="font-size:.82rem;color:var(--blue-500)">✕ Clear filters</a>
        <?php endif; ?>
      </div>

      <?php if(mysqli_num_rows($result)===0): ?>
        <div style="text-align:center;padding:60px 20px;color:var(--gray-400)">
          <div style="font-size:3rem;margin-bottom:12px">🔍</div>
          <h3 style="font-family:'Syne',sans-serif;color:var(--gray-600)">No projects found</h3>
          <p style="margin-top:6px">Try different keywords or <a href="browse.php" style="color:var(--blue-500)">clear filters</a></p>
        </div>
      <?php else: ?>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(268px,1fr));gap:20px">
        <?php while($p=mysqli_fetch_assoc($result)):
          $icon=$p['preview_image']?:'📁';
          $techArr=array_map('trim',explode(',',$p['tech_stack']));
          $grad=$grads[$p['category']]??'linear-gradient(135deg,#1e40af,#3b82f6)';
          $stars=round($p['avg_rating']);
        ?>
        <a href="project.php?id=<?=$p['id']?>" style="text-decoration:none;color:inherit">
          <div class="card">
            <div class="card-img" style="background:<?=$grad?>"><?=$icon?></div>
            <div class="card-body">
              <div class="card-cat"><?=htmlspecialchars($p['category'])?></div>
              <div class="card-title"><?=htmlspecialchars($p['title'])?></div>
              <div class="card-desc"><?=htmlspecialchars($p['description'])?></div>
              <div class="card-tech"><?php foreach(array_slice($techArr,0,3) as $t): ?><span class="tech-pill"><?=htmlspecialchars(trim($t))?></span><?php endforeach; ?></div>
              <div class="card-footer">
                <span style="font-size:.78rem;color:var(--gray-400)"><?=htmlspecialchars($p['seller_name'])?></span>
                <span class="card-price">₹<?=number_format($p['price'])?></span>
              </div>
              <div class="card-rating" style="margin-top:8px;font-size:.75rem">
                <span><?=str_repeat('★',$stars).str_repeat('☆',5-$stars)?></span>
                <?=number_format($p['avg_rating'],1)?> · <?=$p['downloads']?> downloads
              </div>
            </div>
          </div>
        </a>
        <?php endwhile; ?>
      </div>
      <?php endif; ?>

      <!-- PAGINATION -->
      <?php if($totalPages>1): ?>
      <div class="pagination">
        <?php if($page>1): ?><a href="browse.php?<?=http_build_query(array_merge($_GET,['page'=>$page-1]))?>">‹ Prev</a><?php endif; ?>
        <?php for($i=1;$i<=$totalPages;$i++): ?>
          <?php if($i===$page): ?>
            <span class="current"><?=$i?></span>
          <?php else: ?>
            <a href="browse.php?<?=http_build_query(array_merge($_GET,['page'=>$i]))?>"><?=$i?></a>
          <?php endif; ?>
        <?php endfor; ?>
        <?php if($page<$totalPages): ?><a href="browse.php?<?=http_build_query(array_merge($_GET,['page'=>$page+1]))?>">Next ›</a><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
