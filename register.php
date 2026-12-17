<?php
$pageTitle = 'Register';
require_once 'includes/db.php';
if(isLoggedIn()) redirect('index.php');

$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name    = sanitize($conn,$_POST['name']??'');
  $email   = sanitize($conn,$_POST['email']??'');
  $college = sanitize($conn,$_POST['college']??'');
  $role    = in_array($_POST['role']??'',['buyer','seller'])?$_POST['role']:'buyer';
  $pass    = $_POST['password']??'';
  $confirm = $_POST['confirm']??'';

  if(!$name||!$email||!$pass) { $error='Please fill in all required fields.'; }
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)) { $error='Invalid email address.'; }
  elseif(strlen($pass)<6) { $error='Password must be at least 6 characters.'; }
  elseif($pass!==$confirm) { $error='Passwords do not match.'; }
  else {
    $check=mysqli_query($conn,"SELECT id FROM users WHERE email='$email' LIMIT 1");
    if(mysqli_num_rows($check)>0){ $error='Email already registered.'; }
    else {
      $hashed=password_hash($pass,PASSWORD_DEFAULT);
      mysqli_query($conn,"INSERT INTO users (name,email,password,role,college) VALUES ('$name','$email','$hashed','$role','$college')");
      $uid=mysqli_insert_id($conn);
      session_regenerate_id(true);
      $_SESSION['user_id']=$uid; $_SESSION['name']=$name; $_SESSION['role']=$role; $_SESSION['email']=$email;
      redirect($role==='seller'?'seller_dashboard.php':'buyer_dashboard.php');
    }
  }
}
$preRole = $_GET['role']??'buyer';
require_once 'includes/header.php';
?>

<div style="min-height:80vh;display:flex;align-items:center;justify-content:center;padding:40px 20px;background:var(--gray-50)">
  <div style="background:#fff;border-radius:20px;padding:44px 40px;max-width:480px;width:100%;box-shadow:var(--shadow-lg)">
    <div style="text-align:center;margin-bottom:28px">
      <div style="font-size:2.2rem;margin-bottom:8px">🚀</div>
      <h1 style="font-family:'Syne',sans-serif;font-size:1.6rem;font-weight:800">Join ProjectMandi</h1>
      <p style="color:var(--gray-400);font-size:.88rem;margin-top:4px">Create your account and get started</p>
    </div>

    <?php if($error): ?>
    <div style="background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:11px 14px;border-radius:10px;margin-bottom:16px;font-size:.87rem"><?=$error?></div>
    <?php endif; ?>

    <form method="POST">
      <div style="display:flex;gap:6px;background:var(--gray-100);border-radius:10px;padding:4px;margin-bottom:20px">
        <?php foreach(['buyer'=>'🎓 I\'m a Buyer','seller'=>'💼 I\'m a Seller'] as $v=>$label): ?>
        <label style="flex:1;cursor:pointer">
          <input type="radio" name="role" value="<?=$v?>" <?=($preRole===$v||($_POST['role']??$preRole)===$v?'checked':'')?> style="display:none">
          <div style="padding:9px;border-radius:8px;text-align:center;font-weight:600;font-size:.83rem;background:<?=($preRole===$v?'#fff':'transparent')?>;color:<?=($preRole===$v?'var(--blue-600)':'var(--gray-500)')?>;font-family:'Syne',sans-serif;transition:.2s"><?=$label?></div>
        </label>
        <?php endforeach; ?>
      </div>
      <div class="form-group">
        <label class="form-label">Full Name *</label>
        <input name="name" class="form-input" placeholder="Rahul Sharma" value="<?=htmlspecialchars($_POST['name']??'')?>">
      </div>
      <div class="form-group">
        <label class="form-label">College Email *</label>
        <input name="email" type="email" class="form-input" placeholder="rahul@iit.ac.in" value="<?=htmlspecialchars($_POST['email']??'')?>">
      </div>
      <div class="form-group">
        <label class="form-label">College Name</label>
        <input name="college" class="form-input" placeholder="IIT Bombay" value="<?=htmlspecialchars($_POST['college']??'')?>">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Password *</label>
          <input name="password" type="password" class="form-input" placeholder="Min 6 characters">
        </div>
        <div class="form-group">
          <label class="form-label">Confirm Password *</label>
          <input name="confirm" type="password" class="form-input" placeholder="Repeat password">
        </div>
      </div>
      <button type="submit" class="btn btn-accent" style="width:100%;justify-content:center;padding:12px">Create Account →</button>
    </form>
    <div style="text-align:center;margin-top:14px;font-size:.84rem;color:var(--gray-400)">
      Already have an account? <a href="login.php" style="color:var(--blue-500);font-weight:600">Login</a>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
