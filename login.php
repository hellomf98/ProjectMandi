<?php
$pageTitle = 'Login';
require_once 'includes/db.php';
if(isLoggedIn()) redirect('index.php');

$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email    = sanitize($conn,$_POST['email']??'');
  $password = $_POST['password']??'';
  $role     = $_POST['role']??'buyer';

  if(!$email||!$password){ $error='Please fill in all fields.'; }
  else {
    $r=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND role='$role' LIMIT 1");
    $user=mysqli_fetch_assoc($r);
    if($user && password_verify($password,$user['password'])){
      session_regenerate_id(true);
      $_SESSION['user_id']=$user['id'];
      $_SESSION['name']=$user['name'];
      $_SESSION['role']=$user['role'];
      $_SESSION['email']=$user['email'];
      $dest=$user['role']==='seller'?'seller_dashboard.php':'buyer_dashboard.php';
      redirect($dest);
    } else {
      $error='Invalid email, password, or role.';
    }
  }
}
require_once 'includes/header.php';
?>

<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:40px 20px;background:var(--gray-50)">
  <div style="background:#fff;border-radius:20px;padding:44px 40px;max-width:440px;width:100%;box-shadow:var(--shadow-lg)">
    <div style="text-align:center;margin-bottom:28px">
      <div style="font-size:2.4rem;margin-bottom:8px">👋</div>
      <h1 style="font-family:'Syne',sans-serif;font-size:1.6rem;font-weight:800">Welcome Back</h1>
      <p style="color:var(--gray-400);font-size:.88rem;margin-top:4px">Login to your ProjectMandi account</p>
    </div>

    <?php if($error): ?>
    <div style="background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:11px 14px;border-radius:10px;margin-bottom:16px;font-size:.87rem"><?=$error?></div>
    <?php endif; ?>

    <form method="POST">
      <!-- Role Selector -->
      <div style="display:flex;gap:6px;background:var(--gray-100);border-radius:10px;padding:4px;margin-bottom:20px">
        <label style="flex:1;cursor:pointer">
          <input type="radio" name="role" value="buyer" <?=($_POST['role']??'buyer')==='buyer'?'checked':''?> style="display:none">
          <div class="role-opt" id="r_buyer" style="padding:9px;border-radius:8px;text-align:center;font-weight:600;font-size:.85rem;background:<?=($_POST['role']??'buyer')==='buyer'?'#fff':'transparent'?>;color:<?=($_POST['role']??'buyer')==='buyer'?'var(--blue-600)':'var(--gray-500)'?>;box-shadow:<?=($_POST['role']??'buyer')==='buyer'?'var(--shadow-sm)':'none'?>;transition:.2s;font-family:'Syne',sans-serif">🎓 Buyer</div>
        </label>
        <label style="flex:1;cursor:pointer">
          <input type="radio" name="role" value="seller" <?=($_POST['role']??'')==='seller'?'checked':''?> style="display:none">
          <div class="role-opt" id="r_seller" style="padding:9px;border-radius:8px;text-align:center;font-weight:600;font-size:.85rem;background:<?=($_POST['role']??'')==='seller'?'#fff':'transparent'?>;color:<?=($_POST['role']??'')==='seller'?'var(--blue-600)':'var(--gray-500)'?>;box-shadow:<?=($_POST['role']??'')==='seller'?'var(--shadow-sm)':'none'?>;transition:.2s;font-family:'Syne',sans-serif">💼 Seller</div>
        </label>
      </div>

      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input name="email" type="email" class="form-input" placeholder="you@college.edu" value="<?=htmlspecialchars($_POST['email']??'')?>">
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-input" placeholder="Enter your password">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">Login →</button>
    </form>

    <div style="text-align:center;margin-top:16px;font-size:.84rem;color:var(--gray-400)">
      Don't have an account? <a href="register.php" style="color:var(--blue-500);font-weight:600">Sign Up</a>
    </div>
    <div style="background:var(--blue-50);border-radius:10px;padding:12px 14px;margin-top:16px;font-size:.78rem;color:var(--blue-700)">
      <strong>Demo credentials (password: demo1234)</strong><br>
      Seller: rohan@iitb.ac.in &nbsp;|&nbsp; Buyer: sneha@coep.ac.in
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
